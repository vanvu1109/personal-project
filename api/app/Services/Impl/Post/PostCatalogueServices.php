<?php
namespace App\Services\Impl\Post;
use App\Services\Interfaces\Post\PostCatalogueServicesInterface;
use App\Services\Impl\BaseServices;
use App\Http\Repository\Post\PostCatalogueRepo;
use App\Services\Impl\BaseCacheServices;
use App\Classes\Nested;

class PostCatalogueServices extends BaseServices implements PostCatalogueServicesInterface{
    protected $repository;
    //  protected $perpage = 2;
    
    protected $searchFields = ['name'];
    protected $simpleFilter = ['publish'];
    protected $complexFilter = [];

    protected $withFilter = [''];

    protected $cacheTagClear = [];

    //Cache
    protected $cacheKeyPrefix = 'post_catalogues';
 
    public function __construct(PostCatalogueRepo $repository){
        $this->repository = $repository;
        parent::__construct($repository);
    }

    protected function prepareModelData():self{
        $request = $this->context['request'];
        $fillable = $this->repository->getFillable();
        $this->context['payload'] = $request->only($fillable);
        // dd($this->context['payload']);

        return $this;
    }

    protected function beforeSave(): static
    {   
        $request = $this->context['request'];
        $payload = [
            config('app.language_id') => [
                'name' => $request->input('name'),
                'canonical' => $request->input('canonical'),
                'description' => $request->input('description'),
                'content' => $request->input('content'),
                'meta_title' => $request->input('meta_title'),
                'meta_keyword' => $request->input('meta_keyword'),
                'meta_description' => $request->input('meta_description'),
            ]
        ];
        $request->merge(['languages' => $payload]);

        return $this;
    }

    public function afterSave(string $method = '', bool $cache = false): static {
        $nested = new Nested([
            'table' => 'post_catalogues',
            'foreignKey' => 'post_catalogue_id',
            'pivotTable' => 'post_catalogue_language',
        ]);

        $nested->get();
        $nested->recursive(0, $nested->set());
        $nested->action();

        return $this;
    }

    public function prepareBulkModelData():self{
        // $data = $this->context['request']->input('data', []);
        // $payload = [];
        // foreach($data as $item){
        //     $fillabled = Arr::only($item, $this->fillable);
        //     $fillabled['id'] = $item['id'] ?? null;
        //     $fillabled['name'] = $item['name'] ?? null;
        //     $fillabled['canonical'] = $item['canonical'] ?? null;
        //     $fillabled['module'] = $item['module'] ?? null;
        //     $fillabled['publish'] = $item['publish'] ?? null;
        //     $fillabled['created_at'] = now()->format('Y-m-d H:i:s');
        //     $fillabled['updated_at'] = now()->format('Y-m-d H:i:s');
        //     $payload[] = $fillabled;
        // }
        // $this->context['payload'] = $payload;
        return $this;
    }

    protected function getCacheKeyPrefix():string{
        return $this->cacheKeyPrefix;
    }

}