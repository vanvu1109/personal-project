<?php
namespace App\Http\Repository\Post;
use App\Models\Post;
use App\Http\Repository\BaseRepo;

class PostRepo extends BaseRepo
{
    protected $model;
    public function __construct(
        Post $model)
    {
        $this->model = $model;
        parent::__construct($model);
    }
}