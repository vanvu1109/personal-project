<?php
namespace App\Services\Interfaces\Cache;
use App\Services\Interfaces\Cache\CacheServicesInterfaces;
interface CacheSingleServicesInterfaces extends CacheServicesInterfaces{
    public function generateCache();
    public function generateCacheKey();
    public function cacheSingle(string $cacheKeyPrefix = '', $cacheData = null, int $id , $ttl = null);
    public function clearCacheSingle(string $cacheKeyPrefix = '', int $id);
}