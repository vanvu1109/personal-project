<?php
namespace App\Services\Impl;
use App\Traits\HasTransaction;
use Illuminate\Support\Arr; 
use Illuminate\Http\Request;
use App\Traits\HasBuilderSpecifications;
use App\Services\Interfaces\BaseServicesInterface;
abstract class BaseServices implements BaseServicesInterface{
    use HasTransaction, HasBuilderSpecifications;
    protected $repository;
    protected $context;
    protected $result;
    protected $model;
    protected $fillable;
    protected $request;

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



    public function __construct($repository){
        $this->repository = $repository;
        $this->context = [];
        $this->result = []; 
    }

    protected abstract function prepareModelData();
    public abstract function prepareBulkModelData();

    public function paginate($request){
        $this->context = [
            'request' => $request,
            'specifications' => $this->getSpecifications($request)
        ];
        // dd($this->context['specifications']);
        $this->result = $this->repository->paginate($this->context['specifications']);
        return $this->getResult();

    }

    
    protected function setContext($context):self{
        $this->context = $context;
        return $this;
    }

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
        return $this->repository->findById($id);
    }

    protected function getResult(){
        return $this->result;
    }
    
    public function save($request, ?int $id = null){
        try {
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
                ->afterSave()
                ->commit()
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
                    ->setConText($context)
                    ->setRequest($request)
                    ->prepareBulkModelData()
                    ->beforeSave()
                    ->bulksaveModel(action : $action)
                    ->withBulkRelation(action : $action)    
                    ->afterSave()
                    ->commit()
                    ->getResult();

        }catch(\Throwable $th){
            $this->rollBack();
            throw $th;
        }
    }


    private function bulksaveModel($action = ''):self{
        $this->result = match($action){
            'store' => $this->repository->insert($this->context['payload']),
            'update' => $this->bulkUpdate($this->context['payload']),
        };
        return $this;
    }

    private function bulkUpdate($payload){
        foreach($payload as $key => $val){
            $this->repository->update($val['id'], $val);
        }
    }

    public function delete(int $id = 0){
    try{
        $context = ['id' => $id];
        return $this->beginTransaction()
                    ->setConText($context)
                    ->beforeDelete()
                    ->deleteModel()
                    ->afterDelete()
                    ->commit()
                    ->getResult();
    }catch(\Throwable $th){
        $this->rollBack();
        throw $th;
    }
    }

    private function deleteModel():self{
        $id = $this->context['id'];
        $this->model = $this->repository->delete($id);
        $this->result = $this->model;
        return $this;
    }

    public function bulkDelete($request){
        return $this->beginTransaction()
                    ->setRequest($request)
                    ->setConText($request)
                    ->beforeBulkDelete()
                    ->bulkDeleteModel($request)
                    ->afterBulkDelete()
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

    public function showByField(string $field = '', mixed $value){
        $this->result = $this->repository->getModelByField($field, $value);
        return $this->getResult();
    }

    public function attachOrDetach($request, int $id = 0, $relation = '', $action = 'attach'){
        $context = ['request' => $request, 'id' => $id, 'relation' => $relation, 'action' => $action];
        $this->setContext($context)->checkModelExists()->checkIfAttach();
        if(count($this->context['request']->ids)){
            $this->result = $this->model->{$relation}()->{$action}($this->context['request']->ids);   
        }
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