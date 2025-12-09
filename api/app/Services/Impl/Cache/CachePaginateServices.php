<?php
namespace App\Services\Impl\Cache;
use App\Services\Impl\Cache\CacheServices;
use App\Services\Interfaces\Cache\CachePaginateServicesInterfaces;
class CachePaginateServices extends CacheServices implements CachePaginateServicesInterfaces{
    

    public function generateCacheKey():self{
        $request = $this->context['request'];
        $requestParam = $request->all();
        krsort($requestParam);
        $hash = md5(serialize($requestParam));
        $this->cacheKey = "{$this->context['cacheKeyPrefix']}:paginate:{$hash}";
        return $this;
    }

}

