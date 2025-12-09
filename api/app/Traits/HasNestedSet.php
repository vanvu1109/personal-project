<?php
namespace App\Traits;

use App\Classes\Nested;

trait HasNestedSet
{
    public function initNestedSet(string $table = '' ,string $foreignKey= '', string $pivotTable='')
    {
        $this->nested = new Nested(
            [
                'table' => $table,
                'foreignKey' => $foreignKey,
                'pivotTable' => $pivotTable,
            ]
        );
        $this->nested->get();
        $this->nested->recursive(0, $this->nested->set());  
        $this->nested->action();
    }
}