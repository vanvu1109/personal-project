<?php
namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
trait HasTransaction
{
    public function beginTransaction(): self
    {
        DB::beginTransaction();
        return $this;
    }

    public function commit(): self
    {
        DB::commit();
        return $this;
    }

    public function rollBack(): self
    {
        DB::rollBack();
        return $this;
    }

    protected function beforeSave(): self
    {
        return $this;
    }

    protected function afterSave(string $method = '', bool $cache = false): self
    {
        if ($cache) {
           if($method == 'save') {
                $this->cacheServices->cacheSingle($this->cacheKeyPrefix, $this->model, $this->model->id);
            }else if($method === 'bulkSave'){
                if($this->record && count($this->record) && !empty($this->record)){
                    foreach($this->record as $record){
                        $this->cacheServices->cacheSingle($this->cacheKeyPrefix, $record, $record->id);
                    }
                }
            }
            $this->cachePaginateServices->clearCacheTags($this->cacheTagClear);
        }
        return $this;
    }

    protected function withRelation(): self
    {
        $request = $this->context['request'];
        $relationable = $this->repository->getRelationable() ?? [];

        if (count($relationable)) {
            foreach ($relationable as $relation) {
                if ($request->has($relation)) {
                    $this->model->{$relation}()->sync($request->{$relation});
                }
            }
        }

        return $this;
    }

    protected function beforeDelete(): self
    {
        $this->checkModelExists();
        return $this;
    }
    protected function checkModelExists(): self
    {
        $id = $this->context['id'] ?? null;

        if (!$this->model = $this->findById($id)) {
            throw new ModelNotFoundException('Bảng ghi không tồn tại');
        }

        return $this;
    }
    protected function afterDelete(bool $cache = false): self
    {
        if ($cache) {
            $this->cacheServices->clearCacheSingle($this->cacheKeyPrefix, $this->model->id);
            $this->cachePaginateServices->clearCacheTags($this->cacheTagClear);
        }
        return $this;
    }
    
    
    protected function beforeBulkDelete(): self
    {
        return $this;
    }
    
    protected function afterBulkDelete(string $method = '', bool $cache = false): self
    {
        if ($cache) {
            $id = $this->context['request']->ids ?? [];
            foreach ($id as $val) {
                $this->cacheServices->clearCacheSingle($this->cacheKeyPrefix, $val);
            }
            $this->cachePaginateServices->clearCacheTags($this->cacheTagClear);
        }
        return $this;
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



    protected function withBulkRelation(string $action = ''): self
    {
        if ($action === 'store') {
            $customRequest = new Request();
            $customRequest->merge([
                'sort' => 'id,desc',
                'type' => 'all',
                'take' => count($this->request->data),
            ]);

            $record = $this->paginate($customRequest);
            $this->record = $record;
            $relationable = $this->repository->getRelationable() ?? [];
            $payload = $this->request->data;

            krsort($payload);
            $payload = array_values($payload);

            if (count($relationable)) {
                foreach ($relationable as $key => $relation) {
                    foreach ($record as $keyModel => $item) {
                        if (isset($payload[$keyModel][$relation]) && count($payload[$keyModel][$relation])) {
                            $item->{$relation}()->sync($payload[$keyModel][$relation]);
                        }
                    }
                }
            }
        }
        return $this;
    }
}
