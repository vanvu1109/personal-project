<?php
namespace App\Services\Impl\Cache;
use Illuminate\Support\Facades\Cache;
use App\Services\Impl\Cache\CacheServices;
use App\Services\Interfaces\Cache\CacheSingleServicesInterfaces;
class CacheSingleServices extends CacheServices implements CacheSingleServicesInterfaces{

    protected $cacheTTL; // thời gian cache
    protected $context;
    protected $cacheKey; // cacheKeyPrefix:single:id

    public function generateCache():void{
        Cache::put($this->cacheKey, $this->context['cacheData'], $this->cacheTTL);
    }

    public function generateCacheKey():self{
        $this->cacheKey = "{$this->context['cacheKeyPrefix']}:single:{$this->context['id']}";
        return $this;
    }


    public function cacheSingle(string $cacheKeyPrefix = '', $cacheData = null, int $id , $ttl = null){
        $context = [
            'cacheKeyPrefix' => $cacheKeyPrefix,
            'cacheData' => $cacheData,
            'id' => $id
        ];
        return $this->setContext($context)
                ->setCacheTTL($ttl)
                ->generateCacheKey()
                ->generateCache();
    }

    public function clearCacheSingle(string $cacheKeyPrefix = '', int $id){
        $context = [
            'cacheKeyPrefix' => $cacheKeyPrefix,
            'id' => $id
        ];
        $this->setContext($context)->generateCacheKey();
        Cache::forget($this->cacheKey);
    }

    //1 khởi tạo thời gian sống của cache
    //2 generate cacheKeyPrefix
    //3 cache dữ liệu

}