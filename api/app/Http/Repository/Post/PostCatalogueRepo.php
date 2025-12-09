<?php
namespace App\Http\Repository\Post;
use App\Models\PostCatalogue;
use App\Http\Repository\BaseRepo;

class PostCatalogueRepo extends BaseRepo
{
    protected $model;
    public function __construct(
        PostCatalogue $model)
    {
        $this->model = $model;
        parent::__construct($model);
    }
}