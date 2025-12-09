<?php
namespace App\Http\Repository\Language;
use App\Models\Language;
use App\Http\Repository\BaseRepo;

class LanguageRepo extends BaseRepo
{
    protected $model;
    public function __construct(
        Language $model)
    {
        $this->model = $model;
        parent::__construct($model);
    }
}