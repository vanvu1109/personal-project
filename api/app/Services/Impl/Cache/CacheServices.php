<?php
namespace App\Services\Impl\Cache;
use App\Services\Interfaces\Cache\CacheServicesInterfaces;
use Illuminate\Support\Facades\Cache;
abstract class CacheServices implements CacheServicesInterfaces {

    protected $cacheTTL; // thời gian cache
    protected $context;
    protected $cacheKey; // cacheKeyPrefix:single:id


    /**
     * @return $this
     */
    public function setContext(array $context = []):static{ 
        $this->context = $context;
        return $this;
    }

    public function getRandomTTL():int{
        return rand(3600, 7200);
    }

    /**
     * @return $this
     */

    public function setCacheTTL(?int $ttl = null):static{
        $this->cacheTTL = $ttl ?? $this->getRandomTTL();
        return $this;
    }
    public function getCacheTTL():int{
        return $this->cacheTTL;
    }


    public function getCacheKey():string{
        return $this->cacheKey;
    }

    public abstract function generateCacheKey();

    public function clearCacheTags(array $tags = []):void{ 
        Cache::tags($tags)->flush(); 
    }

}