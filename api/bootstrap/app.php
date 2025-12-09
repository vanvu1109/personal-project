<?php

use App\Http\Resources\ApiResource;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Response;
use App\Http\Middleware\ConvertCamelCaseToSnakeCase;
use App\Http\Middleware\SetLocale;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: [
            __DIR__.'/../routes/api.php',
            __DIR__.'/../routes/module/user.php',
            __DIR__.'/../routes/module/languages.php',
            __DIR__.'/../routes/module/post_catalogue.php',
        ],
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'jwt' => App\Http\Middleware\Jwt::class,
            'convert' => ConvertCamelCaseToSnakeCase::class,
            'checkApi' => App\Http\Middleware\CheckApiPermission::class,
            'setLocale' => SetLocale::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
       $exceptions->render(function (AuthenticationException $exception, $request) {
           return ApiResource::messages($exception->getMessage(),Response::HTTP_UNAUTHORIZED);
       });
       $exceptions->render(function (ModelNotFoundException $exception, $request) {
           return ApiResource::messages($exception->getMessage(),Response::HTTP_UNAUTHORIZED);
       });
    })->create();
