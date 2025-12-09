<?php
namespace App\Http\Repository\User;
use App\Models\UserCatalogue;
use App\Http\Repository\BaseRepo;
class UserCatalogueRepo extends BaseRepo
{
    protected $model;
    public function __construct(UserCatalogue $model)
    {
        $this->model = $model;
        parent::__construct($model);
    }
}