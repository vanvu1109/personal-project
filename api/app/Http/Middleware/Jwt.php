<?php

namespace App\Http\Middleware;

use App\Http\Resources\ApiResource;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Facades\JWTAuth; 

class Jwt
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next , $guard = ''): Response
    {
        try{
            if(!$request->hasHeader('Authorization')){
                return ApiResource::messages('Khong tim thay authorization hop le',Response::HTTP_UNAUTHORIZED);
            }
            $payload = JWTAuth::parseToken()->getPayload();
            if($guard !== $payload->get('guard')){
                return ApiResource::messages('Khong tim thay authorization hop le',Response::HTTP_UNAUTHORIZED);
            }
            JWTAuth::parseToken()->authenticate();
            
        }catch(TokenInvalidException){
            return ApiResource::messages('Token khong hop le',Response::HTTP_UNAUTHORIZED);
        }catch(TokenExpiredException){
            return ApiResource::messages('Phien dang nhap da het han',Response::HTTP_UNAUTHORIZED);
        }catch(\Throwable $th){
            return ApiResource::messages($th->getMessage(),Response::HTTP_UNAUTHORIZED);
        }
        return $next($request);
    }
}
