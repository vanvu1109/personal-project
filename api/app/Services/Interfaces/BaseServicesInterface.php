<?php
namespace App\Services\Interfaces;

interface BaseServicesInterface {
    public function findById(int $id = 0);
    public function save($request, ?int $id = 0);
    public function bulkSave($request, string $action = '');
    public function delete(int $id = 0);
    public function bulkDelete($request);
    public function show(int $id = 0);
    public function attachOrDetach($request, int $id= 0 , $relation = '', string $action = 'attach');
    public function paginate($request);
    public function showByField(string $field = '', mixed $value);
}