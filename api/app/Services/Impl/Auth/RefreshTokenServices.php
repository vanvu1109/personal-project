<?php
namespace App\Services\Impl\Auth;
use App\Services\Interfaces\Auth\RefreshTokenServicesInterface;
use App\Http\Repository\Auth\RefreshToken;
use Illuminate\Support\Facades\DB;

class RefreshTokenServices implements RefreshTokenServicesInterface{

    protected $repository;
    public function __construct(RefreshToken $repository){
        $this->repository = $repository;
    }

    public function create($request){
        DB::beginTransaction();
        try{
            $payload = $request->all();
            $refreshToken = $this->repository->create($payload);
            DB::commit();
            return $refreshToken;
        }catch(\Throwable $th){
            DB::rollBack();
            throw $th;
        }
    }

    public function findTokenValid($token = ''){
        return $this->repository->findTokenValid($token);
    }

    public function revokeAllTokenValid($userId = 0){
        return $this->repository->revokeAllTokenValid($userId);
    }
}