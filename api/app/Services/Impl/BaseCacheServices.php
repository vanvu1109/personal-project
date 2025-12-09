<?php
namespace App\Services\Impl;
use App\Traits\HasTransaction;
use Illuminate\Support\Arr; 
use Illuminate\Http\Request;
use App\Traits\HasBuilderSpecifications;
use Illuminate\Support\Facades\Cache;
use App\Services\Interfaces\Cache\CacheSingleServicesInterfaces as CacheSingleServices;
use App\Services\Interfaces\Cache\CachePaginateServicesInterfaces as CachePaginateServices;
use App\Services\Impl\Cache\CacheServices;
abstract class BaseCacheServices{
    use HasTransaction, HasBuilderSpecifications;
    protected $repository;
    protected $context;
    protected $result;
    protected $model;
    protected $fillable;
    protected $request;
    protected $record;

    protected $cacheServices;
    protected $cachePaginateServices;
    protected $cache;
    //PAGINATE

    protected const PERPAGE = 10;
    protected $perpage = self::PERPAGE;
    protected $searchField = ['name'];
    protected $simpleFilter = ['id', 'publish'];
    protected $complexFilter = ['id'];
    protected $dateFilter = ['created_at'];

    protected $sort = ['id', 'desc'];
    protected $with = [];
    protected $withFilter = [];

    protected $cacheTagClear = [];

    public function __construct($repository){
        $this->repository = $repository;
        $this->context = [];
        $this->result = []; 
        $this->cacheServices = app(CacheSingleServices::class);
        $this->cachePaginateServices = app(CachePaginateServices::class);
    }

    public function paginate($request){
        $this->context = [
            'request' => $request,
            'specifications' => $this->getSpecifications($request),
            'cacheKeyPrefix' => $this->getCacheKeyPrefix()
        ];
        $cacheKey = $this->cachePaginateServices->setContext($this->context)->generateCacheKey()->getCacheKey(); 
        $cacheTTL = $this->cachePaginateServices->setCacheTTL()->getCacheTTL();
        $tag = "{$this->context['cacheKeyPrefix']}:paginate";
        $this->result = Cache::tags($tag)->remember(
            $cacheKey,
            $cacheTTL,
            function () {
                return $this->repository->paginate($this->context['specifications']);
            }
            
        );
        return $this->getResult();
    }

    
    protected function setContext($context):self{ 
        $this->context = $context;
        return $this;
    }
    protected abstract function prepareModelData();
    protected abstract function getCacheKeyPrefix():string;

    protected function setRequest(Request $request):self{
        $this->request = $request;
        return $this;
    }
    protected function setFillable(){
        $this->fillable = $this->repository->getFillable();
    }

    protected function getRelationable(){
        return $this->repository->getRelationable();
    }
    

    public function findById(int $id = 0){  
        $context = ['cacheKeyPrefix' => $this->getCacheKeyPrefix(), 'id' => $id];
        $cacheKey = $this->cacheServices->setContext($context)->generateCacheKey()->getCacheKey();
        $cacheTTL = $this->cacheServices->setCacheTTL()->getCacheTTL();
        return Cache::remember(
            $cacheKey,
            $cacheTTL,
            function () use ($id){
            return $this->repository->findById($id);
        }
    );
    }

    protected function getResult(){
        return $this->result;
    }
    
    public function save($request, ?int $id = null){
        try{
            $context = [
            'request' => $request,
            'id' => $id
        ];
        return $this->beginTransaction()
                ->setContext($context)
                ->prepareModelData()
                ->beforeSave()
                ->saveModel()
                ->withRelation()
                ->commit()
                ->afterSave(method : 'save', cache : true)
                ->getResult();
        }catch(\Throwable $th){
            $this->rollBack();
            throw $th;
        }
    }

    private function saveModel():self{
        $id = $this->context['id'];
        $payload = $this->context['payload'];
        $this->model = (!$id) 
                ? $this->repository->create($payload) 
                : $this->repository->update($id,$payload);
        $this->result = $this->model;
        return $this;
    }

    public function bulkSave($request, string $action = ''){
        $context = [
            'request' => $request
        ];

        try{
            return $this->beginTransaction()
                    ->setContext($context)
                    ->setRequest($request)
                    ->prepareBulkModelData()
                    ->beforeSave()
                    ->bulksaveModel(action : $action)
                    ->withBulkRelation(action : $action)    
                    ->commit()
                    ->afterSave(method: 'bulkSave', cache: true)
                    ->getResult();

        }catch(\Throwable $th){
            $this->rollBack();
            throw $th;
        }
    }

     public function prepareBulkModelData():self{
        $data = $this->context['request']->input('data', []);
        $payload = [];
        foreach($data as $item){
            $fillabled = Arr::only($item, $this->fillable);
            $fillabled['id'] = $item['id'] ?? null;
            $fillabled['name'] = $item['name'] ?? null;
            $fillabled['canonical'] = $item['canonical'] ?? null;
            $fillabled['publish'] = $item['publish'] ?? null;
            $fillabled['created_at'] = now()->format('Y-m-d H:i:s');
            $fillabled['updated_at'] = now()->format('Y-m-d H:i:s');
            $payload[] = $fillabled;
        }
        $this->context['payload'] = $payload;
        return $this;
    }



    private function bulksaveModel($action = ''):self{
        $this->result = match($action){
            'store' => $this->repository->insert($this->context['payload']),
            'update' => $this->repository->upsert($this->context['payload'], ['id']),
        };
        return $this;
    }

    public function delete(int $id = 0){
        try{
            $context = ['id' => $id];
            return $this->beginTransaction()
                        ->setConText($context)
                        ->beforeDelete()
                        ->deleteModel()
                        ->afterDelete(cache : true)
                        ->commit()
                        ->getResult();
        }catch(\Throwable $th){
            $this->rollBack();
            throw $th;
        }
    }

    private function deleteModel():self{
        $id = $this->context['id'];
        $this->result = $this->repository->delete($id);
        return $this;
    }

    public function bulkDelete($request){
        return $this->beginTransaction()
                    ->setRequest($request)
                    ->setConText($request)
                    ->beforeBulkDelete()
                    ->bulkDeleteModel($request)
                    ->afterBulkDelete(method : 'bulkDelete', cache : true)
                    ->commit()
                    ->getResult();
    }

    private function bulkDeleteModel($request):self{
        $ids = $request->input('ids', []);
        $this->result = $this->repository->bulkDelete($ids);
        return $this;
    }

    public function show(int $id = 0){
        $context = ['id' => $id];
        $this->setContext($context)->checkModelExists();
        $this->result = $this->model;
        return $this->getResult();
    }

    public function attachOrDetach($request, int $id = 0, $relation = '', $action = 'attach'){
        $context = ['request' => $request, 'id' => $id, 'relation' => $relation, 'action' => $action];
        $this->setContext($context)->checkModelExists()->checkIfAttach();
        if(count($this->context['request']->ids)){
            $this->result = $this->model->{$relation}()->{$action}($this->context['request']->ids);   
        }
        // $this->cache->clearCacheTags($this->cacheTagClear);
        return $this->getResult(); 
    }

    private function checkIfAttach():self{
        if($this->context['action'] === 'attach'){
            $relation = $this->context['relation'] ?? null;
            $request = $this->context['request'];
            $ids = $request->ids ?? [];
            if($relation && !empty($relation)){
                $existingIds = $this->model->{$relation}()->pluck("{$relation}.id")->toArray();
                $attachableIds = array_diff($ids, $existingIds);
                $request->merge(['ids' => $attachableIds]); 
            }
        }
        return $this;
    }

}