<?php
namespace App\Http\Repository;

class BaseRepo
{
    protected $model;
    public function __construct($model)
    {
        $this->model = $model;
    }

    public function paginate(array $specs = []){
    return $this->model
        ->keyword($specs['keyword'])
        ->simpleFilter($specs['filter']['simple'])
        ->complexFilter($specs['filter']['complex'])
        ->dateFilter($specs['filter']['date'])
        ->withFilter($specs['filter']['with'])    
        ->take($specs['take'] ?? null)
        ->orderBy($specs['sort'][0], $specs['sort'][1])
        ->when(
            $specs['type'],
            fn($q) => $q->get(),
            fn($q) => $q->paginate($specs['perpage'])       
        );

    }
    
    public function findById(int $id = 0)
    {
        return $this->model->find($id);
    }

    public function getFillable()
    {
        return $this->model->getFillable();
    }

    public function create(array $payload)
    {
        return $this->model->create($payload);
    }

    public function update(int $id = 0, $payload = []){
    $model = $this->findById($id);
    $model->fill($payload);
    $model->save();
    $model->fresh();
    return $model;
    }

    public function upsert($payload = []){
        return $this->model->upsert($payload,['id']);
    }

    public function insert(array $payload){
        return $this->model->insert($payload);
    }

    public function delete(int $id = 0){
        $model = $this->findById($id);
        $model->delete();
        return $model;
    }

    public function bulkDelete(array $ids = []){
        return $this->model->whereIn('id', $ids)->delete();
    }

    public function getRelationable(){
        return $this->model->getRelationable();
    } 

    public function getModelByField($field = '', $value){
        return $this->model->where($field, '=', $value)->first();
    }
}