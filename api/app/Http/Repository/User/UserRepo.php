<?php
namespace App\Http\Repository\User;
use App\Models\User;
use App\Http\Repository\BaseRepo;
class UserRepo extends BaseRepo
{
    protected $model;
    public function __construct(User $model)
    {
        $this->model = $model;
        parent::__construct($model);
    }
}