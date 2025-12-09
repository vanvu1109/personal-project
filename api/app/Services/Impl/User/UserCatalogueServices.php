<?php
namespace App\Services\Impl\User;
use App\Services\Interfaces\User\UserCatalogueServicesInterface;
use App\Services\Impl\BaseServices;
use App\Http\Repository\User\UserCatalogueRepo;
use App\Services\Impl\BaseCacheServices;
use Illuminate\Support\Arr;
class UserCatalogueServices extends BaseServices implements UserCatalogueServicesInterface{
    protected $repository;
    //  protected $perpage = 2;
    
    protected $searchFields = ['name', 'canonical'];
    protected $simpleFilter = ['canonical', 'publish'];
    protected $complexFilter = ['id'];

    protected $withFilter = ['users'];

    protected $cacheTagClear = ['user_catalogues:paginate'];

    //Cache
    protected $cacheKeyPrefix = 'user_catalogues';
 
    public function __construct(UserCatalogueRepo $repository){
        $this->repository = $repository;
        parent::__construct($repository);
    }

    protected function prepareModelData():self{
        $request = $this->context['request'];
        $fillable = $this->repository->getFillable();
        $this->context['payload'] = $request->only($fillable);
        return $this;
    }

    protected function getCacheKeyPrefix():string{
        return $this->cacheKeyPrefix;
    }

    public function prepareBulkModelData(): self{
    $fillable = $this->repository->getFillable();
    $data = $this->context['request']->input('data', []);
    $payload = [];
    foreach ($data as $item) {
        $fillabled = Arr::only($item, $fillable);

        // Bắt buộc id phải có
        $fillabled['id'] = $item['id'];

        // Chỉ set khi có thật trong input
        foreach ($fillabled as $field => $value) {
            if (array_key_exists($field, $item)) {
                $fillabled[$field] = $item[$field];
            }
        }
        $fillabled['created_at'] = now();
        $fillabled['updated_at'] = now();
        $payload[] = $fillabled;
    }

    $this->context['payload'] = $payload;

    return $this;
}

}