<?php
namespace App\Services\Interfaces\Cache;
interface CacheServicesInterfaces {
    public function setContext(array $context = []);
    public function getRandomTTL(): int;
    public function setCacheTTL(?int $ttl = null): static;
    public function getCacheTTL(): int;
    public function getCacheKey(): string; // <-- Bổ sung phương thức này
}