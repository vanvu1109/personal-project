<?php
namespace App\Services\Interfaces\Cache;
use App\Services\Interfaces\Cache\CacheServicesInterfaces;
interface CachePaginateServicesInterfaces extends CacheServicesInterfaces{
    public function generateCacheKey();
}