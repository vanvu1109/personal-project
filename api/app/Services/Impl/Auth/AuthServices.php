<?php
namespace App\Services\Impl\Auth;

use App\Http\Resources\User\UserResource;
use App\Services\Interfaces\Auth\AuthServicesInterface;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use App\Services\Impl\Auth\RefreshTokenServices;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use App\Services\Interfaces\User\UserServicesInterface as UserServices;
use App\Services\Impl\BaseServices;
class AuthServices  implements AuthServicesInterface  {

    private $auth;
    private $context;
    private $accessToken;
    private $refreshToken;
    private $resfreshTokenServices;
    private $userServices;
    private const REFRESH_TOKEN_COOKIE_NAME = 'refresh_token';
    private const REFRESH_TOKEN_TTL = 7;
    private const ACESSTOKEN_TTL = 60;
    public function __construct(RefreshTokenServices $refreshTokenServices, UserServices $userServices)
    {
        /** @var Tymon\JWTAuth\JWTAuth */
        $this->auth = auth('api');
        $this->context = [];
        $this->resfreshTokenServices = $refreshTokenServices;
        $this->userServices = $userServices;
    }

    public function setContext($context):self{
        $this->context = $context;
        return $this;
    }

    public function login($request){
        $context = [
            'credentials' => [
                'email' => $request->email,
                'password' => $request->password
            ]
        ];

        return $this->setContext($context)->genenerateAcessToken()->generateRefreshToken()->generateResponse();
    }

    public function genenerateAcessToken():self{
        $this->auth->setTTL(self::ACESSTOKEN_TTL);
        $this->auth->claims(['guard' => 'api']);
        $accessToken = $this->auth->attempt($this->context['credentials']);
        $this->accessToken = $accessToken;
        return $this;
    }

    public function generateRefreshToken():self{
        $resfreshToken = Str::uuid();
        $this->refreshToken = $resfreshToken;
        $payload = [
            'refresh_token' => $resfreshToken,
            'user_id' => $this->auth->user()->id,
            'expires_at' => now()->addDays(self::REFRESH_TOKEN_TTL)
        ];
        $authRequest = new Request;
        $authRequest->merge($payload);
        $this->resfreshTokenServices->create($authRequest);
        return $this;
    }

    public function generateResponse(){
        return [
            'auth' => [
                'accessToken' => $this->accessToken,
                'tokenType' => 'Bearer',
                'expiresAt' => self::ACESSTOKEN_TTL * 60,  
                'user' => new UserResource($this->auth->user()),
            ],
            'authCookie' => Cookie::make(self::REFRESH_TOKEN_COOKIE_NAME, $this->refreshToken, self::REFRESH_TOKEN_TTL * 60 * 24, '/', false, true, false, 'Lax')
        ];
    }

    public function getMe(){
        $user = $this->auth->user();
        return new UserResource($user);
    }

    public function logout(){
        $this->auth->logout();
        $this->auth->invalidate();
    }

    public function refresh($request){
        return 
            $this->checkHeaderToken($request)
            ->checkTokenReused()
            ->genenerateNewAcessToken()
            ->generateRefreshToken()
            ->generateResponse();
    }

    private function checkHeaderToken($request):self{
        $refreshTokenCookie = $request->Cookie(self::REFRESH_TOKEN_COOKIE_NAME);
        if(!$refreshTokenCookie){
            throw new AuthenticationException('Không có RefreshToken hợp lệ');
        }
        $resfreshToken = $this->resfreshTokenServices->findTokenValid($refreshTokenCookie);
        if(!$resfreshToken){
            throw new ModelNotFoundException('RefreshToken hợp lệ');
        }
        $this->context['refreshTokenDB'] = $resfreshToken;
        return $this;
    }

    private function checkTokenReused():self{
        if($this->context['refreshTokenDB']->was_used === 1){
            throw new AuthenticationException('Phát hiện RefreshToken được sử dụng lại',[
                Log::warning('Phát hiện RefreshToken được sử dụng lại', [
                    'refreshToken' => $this->context['refreshTokenDB']->refresh_token,
                    'userId' => $this->context['refreshTokenDB']->user_id,
                    'ip' => request()->ip(),
                    'timestamp' => now()
                ])
            ]);

            $this->resfreshTokenServices->revokeAllTokenValid($refreshTokenDB->user_id);
        }
        return $this;
    }

    private function genenerateNewAcessToken(){
        $this->context['refreshTokenDB']->update(['was_used' => 1]); 
        $user = $this->userServices->findById($this->context['refreshTokenDB']->user_id);
        $this->auth->setTTL(self::ACESSTOKEN_TTL);
        $this->auth->claims(['guard' => 'api']);
        $accessToken = $this->auth->login($user);
        $this->accessToken = $accessToken;
        return $this;
    }
}