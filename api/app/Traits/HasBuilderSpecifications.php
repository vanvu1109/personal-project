<?php
namespace App\Traits;
use Illuminate\Http\Request;


trait HasBuilderSpecifications {
   public function buildFilter(Request $request, array $filter = []): array {
    $conditions = [];
    foreach ($filter as $key => $val) {
        if ($request->has($val)) {
            $value = $request->input($val);

            // nếu là mảng (vd: id[in] => ...), giữ nguyên
            if (is_array($value)) {
                $conditions[$val] = $value;
            } else {
                $conditions[$val] = $value;
            }
        }
    }
    return $conditions;
    }   


    private function getSpecifications(Request $request):array{
        return [
            'type' => $request->input('type') === 'all',
            'perpage' => $request->input('perpage') ?? $this->perpage,
            'keyword' => [
                'q' => $request->input('keyword'),
                'searchFields' => $this->searchFields
            ],
            'take' => $request->take ?? null,
            'sort'  => $request->sort ? explode(',', $request->sort) : $this->sort,
            'filter' => [   
                'simple' => $this->buildFilter($request, $this->simpleFilter),
                'complex' => $this->buildFilter($request, $this->complexFilter),  
                'date' => $this->buildFilter($request, $this->dateFilter), 
                'with' => $this->buildFilter($request, $this->withFilter),
            ],
            'with' => $this->with //phục vụ cho việc lấy dữ liệu
        ];
    }
        
}