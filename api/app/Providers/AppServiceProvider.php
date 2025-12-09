<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Interfaces\Auth\AuthServicesInterface;
use App\Services\Impl\Auth\AuthServices;
use App\Services\Interfaces\Auth\RefreshTokenServicesInterface;
use App\Services\Impl\Auth\RefreshTokenServices;
use App\Services\Impl\User\UserServices;
use App\Services\Interfaces\User\UserServicesInterface;
use App\Services\Impl\BaseServices;
use App\Services\Interfaces\BaseServicesInterface;
use App\Services\Interfaces\Cache\CacheServicesInterfaces;
use App\Services\Impl\Cache\CacheServices;
use App\Services\Impl\Cache\CacheSingleServices;
use App\Services\Interfaces\Cache\CacheSingleServicesInterfaces;
use App\Services\Impl\Cache\CachePaginateServices;
use App\Services\Interfaces\Cache\CachePaginateServicesInterfaces;
use App\Services\Impl\User\UserCatalogueServices;
use App\Services\Interfaces\User\UserCatalogueServicesInterface;
use App\Services\Impl\Permission\PermissionServices;
use App\Services\Interfaces\Permission\PermissionServicesInterface;
use App\Services\Impl\Language\LanguageServices;
use App\Services\Interfaces\Language\LanguageServicesInterface;
use App\Services\Impl\Post\PostCatalogueServices;
use App\Services\Interfaces\Post\PostCatalogueServicesInterface;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthServicesInterface::class, AuthServices::class);
        $this->app->bind(RefreshTokenServicesInterface::class, RefreshTokenServices::class);
        $this->app->bind(UserServicesInterface::class, UserServices::class);
        $this->app->bind(BaseServicesInterface::class, BaseServices::class);
        $this->app->bind(CacheServicesInterfaces::class, CacheServices::class);
        $this->app->bind(CacheSingleServicesInterfaces::class, CacheSingleServices::class);
        $this->app->bind(CachePaginateServicesInterfaces::class, CachePaginateServices::class);
        $this->app->bind(UserCatalogueServicesInterface::class, UserCatalogueServices::class);
        $this->app->bind(PermissionServicesInterface::class, PermissionServices::class);
        $this->app->bind(LanguageServicesInterface::class, LanguageServices::class);
        $this->app->bind(PostCatalogueServicesInterface::class, PostCatalogueServices::class);
    }
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        
    }
}
