<?php
namespace App\Http\Repository\Auth;
use App\Models\RefreshToken as RefreshTokenModel;
use App\Http\Repository\BaseRepo;
class RefreshToken extends BaseRepo
{
    protected $model;
    public function __construct(RefreshTokenModel $model)
    {
        $this->model = $model;
        parent::__construct($model);
    }
    
    public function create(array $payload): RefreshTokenModel
    {
        return $this->model->create($payload)->fresh();
    }

    public function findTokenValid($token): ?RefreshTokenModel
    {
        return $this->model->where('refresh_token', $token)->where('expires_at', '>', now())->first();
    }

    public function revokeAllTokenValid($userId)
    {
        $this->model->where('user_id', $userId)->update(['is_revoked' => true]);
    }
}