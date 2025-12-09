<?php
namespace App\Traits;

use Illuminate\Support\Carbon;
trait HasQuery {

    // public function scopeTake($query ,  $take = null){
    //     if(!is_null($take)){
    //         $query->take($take);
    //     }
    //     return $query;
    // }

    public function scopeKeyWord($query , array $keyword = []){
        if(!is_null($keyword['q'])){
           foreach($keyword['searchFields'] as $field){
                $query->orWhere($field, 'like', '%'.$keyword['q'].'%');
            }
        }
        return $query;
    }

    public function scopeSimpleFilter($query , array $filter = []){
        if(!is_null($filter) && count($filter)){
            foreach($filter as $key => $val){
                if($val !== 0 && !empty($val) && !is_null($val)){
                    $query->where($key, $val);
                }
            }
        }
        return $query;
    }

    public function scopeComplexFilter($query, array $filter = []){
        if(!is_null($filter) && count($filter)){
            foreach($filter as $field => $condition){
                 if (!is_array($condition)) {
                $condition = ['eq' => $condition]; // tự hiểu là so sánh bằng
                }
                foreach($condition as $operator => $value){
                    switch($operator){
                        case 'gt' : 
                            $query->where($field, '>', $value);
                            break;
                        case 'gte' : 
                            $query->where($field, '>=', $value);
                            break;
                        case 'lt' : 
                            $query->where($field, '<', $value);
                            break;
                        case 'lte' : 
                            $query->where($field, '<=', $value);
                            break;
                        case 'eq' : 
                            $query->where($field, '=', $value);
                            break;
                        case 'in' : 
                            $in = explode(',', $value);
                            $query->whereIn($field, $in);
                            break;
                        case 'between' :
                            [$min, $max] = explode(',', $value);
                            $query->whereBetween($field, [$min, $max]);
                            break; 
                    }
                }
            }
        }
        return $query;
    }


    public function scopeDateFilter($query, array $filter = []){
        if(!is_null($filter) && count($filter)){
            foreach($filter as $field => $conditon){
                foreach($conditon as $operator => $date){
                    $explodeDate = explode(',', $date);
                    if(count($explodeDate) === 1){
                        $dateFormat = Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
                    }

                    switch($operator){
                        case 'gt' : 
                            $query->where($field, '>', Carbon::parse($dateFormat)->startOfDay());
                            break;
                        case 'gte' : 
                            $query->where($field, '>=', Carbon::parse($dateFormat)->startOfDay());
                            break;
                        case 'lt' : 
                            $query->where($field, '<', Carbon::parse($dateFormat)->startOfDay());
                            break;
                        case 'lte' : 
                            $query->where($field, '<=', Carbon::parse($dateFormat)->startOfDay());
                            break;
                        case 'eq' : 
                            $query->where($field, '=', Carbon::parse($dateFormat)->startOfDay());;
                            break;
                        case 'between' :
                            [$startDate, $endDate] = explode(',', $date);
                            $startDate = Carbon::createFromFormat('d-m-Y', $startDate)->format('Y-m-d');
                            $endDate = Carbon::createFromFormat('d-m-Y', $endDate)->format('Y-m-d');
                            $query->whereBetween($field, [
                                Carbon::parse($startDate)->startOfDay(),
                                Carbon::parse($endDate)->endOfDay()
                            ]);
                            break; 
                    }
                }
            }
        }
        return $query;
    }
    
    public function scopeWithFilter($query, array $filter = []){
        if(count($filter)){
            foreach($filter as $model => $conditon){
                $query->whereHas($model, function($subquery) use ($conditon){
                    $this->applyRelationRecursive($subquery, $conditon);
                });
            }
        }
        return $query;
    }

    private function applyRelationRecursive($query, array $conditon = []){
        $fieldCondition = [];
        $relationCondition = [];

        $operatorArray = array_flip(['gt', 'gte', 'lt', 'lte', 'eq', 'in', 'between']);
        foreach($conditon as $key => $val){
            if(isset($val) && is_array($val) && array_intersect_key($val, $operatorArray)){
                $fieldCondition[$key] = $val;
            }else{
                $relationCondition[$key] = $val;
            }
        }
        $this->scopeComplexFilter($query, $fieldCondition);
        if(count($relationCondition) && is_array($relationCondition)){
            foreach($relationCondition as $key => $val){
                $query->whereHas($key, function($recursiveQuery) use ($val){
                    $this->applyRelationRecursive($recursiveQuery, $val);
                });
            }
        }
    }

}

