<?php
namespace App\Http\Repository\Permission;
use App\Models\Permission;
use App\Http\Repository\BaseRepo;

class PermissionRepo extends BaseRepo
{
    protected $model;
    public function __construct(
        Permission $model)
    {
        $this->model = $model;
        parent::__construct($model);
    }
}