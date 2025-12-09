<?php

namespace App\Http\Middleware;

use App\Http\Resources\ApiResource;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;
use App\Services\Interfaces\Permission\PermissionServicesInterface as PermissionServices;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Models\User;
use Symfony\Component\Finder\Exception\AccessDeniedException;

class CheckApiPermission
{
    private $permissionServices;
    private $auth;

    public function __construct(PermissionServices $permissionServices)
    {
        $this->permissionServices = $permissionServices;
        $this->auth = auth('api');
    }

    public function handle(Request $request, Closure $next): Response
    {
        // try {
        //     $action = $request->route()->getActionName();
        //     [$controller, $method] = explode('@', $action);
        //     $controller = str_replace('_controller', '', Str::snake(class_basename($controller)));
        //     $permissionName = "{$controller}:{$method}";

        //     // Tìm quyền trong bảng permissions
        //     if (!$permission = $this->permissionServices->showByField('canonical', $permissionName)) {
        //         throw new ModelNotFoundException('Không tìm thấy quyền hợp lệ');
        //     }

        //     $requiredPermission = $permission->id;

        //     /** @var User $user */
        //     $user = $this->auth->user();
        //     if (!$user) {
        //         throw new AuthenticationException('Không tìm thấy người dùng hợp lệ');
        //     }

        //     // Load tất cả quyền của user (thông qua user_catalogues)
        //     $user->load(['user_catalogues.permissions']);

        //     if ($user->user_catalogues->isEmpty()) {
        //         throw new AccessDeniedException('Bạn không có quyền truy cập hợp lệ');
        //     }

        //     $hasPermission = false;

        //     // Duyệt qua các catalogue của user
        //     foreach ($user->user_catalogues as $catalogue) {
        //         // Lấy tất cả permission ID thuộc module tương ứng
        //         $permissionIds = $catalogue->permissions
        //             ->where('module', $controller . 's')
        //             ->pluck('id')
        //             ->toArray();

        //         if (in_array($requiredPermission, $permissionIds)) {
        //             $hasPermission = true;
        //             break;
        //         }
        //     }
        //     if (!$hasPermission) {
        //        return ApiResource::messages('Bạn không có quyền truy cập hợp lệ', Response::HTTP_FORBIDDEN);
        //     }
        // } catch (\Throwable $th) {
        //     throw $th;
        // }

        return $next($request);
    }
}
