<?php
namespace App\Http\Controllers\Api\V1\Auth;
use App\Http\Controllers\Controller;
use App\Services\Impl\Auth\AuthServices;
use App\Http\Requests\Auth\AuthRequest;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class AuthController extends Controller {
    private $authServices;
    public function __construct(AuthServices $authServices)
    {
        $this->authServices= $authServices;
    }
    public function authenticate(AuthRequest $request){
        $response = $this->authServices->login($request);
        return ApiResource::ok($response['auth'], 'Đăng nhập thành công')->withCookie($response['authCookie']);
    }

    public function me(){
        $response = $this->authServices->getMe();
        return ApiResource::ok($response, 'Lấy thông tin người dùng thành công');
    }

    public function logout(){
        $response = $this->authServices->logout();
        return ApiResource::ok($response, 'Đăng xuất thành công');
    }

    public function refreshToken(Request $request){
        $response = $this->authServices->refresh($request);
        return ApiResource::ok($response, 'Refresh token thanh cong')->withCookie($response['authCookie']);
    }
}