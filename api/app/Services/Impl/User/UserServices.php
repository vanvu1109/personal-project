<?php
namespace App\Services\Impl\User;
use App\Services\Interfaces\User\UserServicesInterface;
use App\Services\Impl\BaseServices;
use App\Http\Repository\User\UserRepo;
use App\Services\Impl\BaseCacheServices;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Arr;
class UserServices extends BaseServices implements UserServicesInterface{
    protected $repository;
    //  protected $perpage = 2;
    
    protected $searchFields = ['name'];
    protected $simpleFilter = ['publish', 'id'];
    protected $complexFilter = ['email', 'password'];

    protected $withFilter = ['user_catalogues'];

    protected $cacheTagClear = [];

    //Cache
    protected $cacheKeyPrefix = 'users';
 
    public function __construct(UserRepo $repository){
        $this->repository = $repository;
        parent::__construct($repository);
    }

    public function prepareModelData():self{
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
            $fillabled['email'] = $item['email'] ?? null;
            $fillabled['password'] = Hash::make($item['password']);
            $fillabled['name'] = $item['name'] ?? null;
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