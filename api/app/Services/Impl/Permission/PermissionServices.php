<?php
namespace App\Services\Impl\Permission;
use App\Services\Interfaces\Permission\PermissionServicesInterface;
use App\Services\Impl\BaseServices;
use App\Http\Repository\Permission\PermissionRepo;
use App\Services\Impl\BaseCacheServices;
use Illuminate\Support\Arr;
class PermissionServices extends BaseServices implements PermissionServicesInterface{
    protected $repository;
    //  protected $perpage = 2;
    
    protected $searchFields = ['name'];
    protected $simpleFilter = ['publish'];
    protected $complexFilter = [];

    protected $withFilter = [''];

    protected $cacheTagClear = [];

    //Cache
    protected $cacheKeyPrefix = 'permissions';
 
    public function __construct(PermissionRepo $repository){
        $this->repository = $repository;
        parent::__construct($repository);
    }

    protected function prepareModelData():self{
        $request = $this->context['request'];
        $fillable = $this->repository->getFillable();
        $this->context['payload'] = $request->only($fillable);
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
            $fillabled['module'] = $item['module'] ?? null;
            $fillabled['publish'] = $item['publish'] ?? null;
            $fillabled['created_at'] = now()->format('Y-m-d H:i:s');
            $fillabled['updated_at'] = now()->format('Y-m-d H:i:s');
            $payload[] = $fillabled;
        }
        $this->context['payload'] = $payload;
        return $this;
    }

    protected function getCacheKeyPrefix():string{
        return $this->cacheKeyPrefix;
    }

}