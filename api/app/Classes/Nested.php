<?php
namespace App\Classes;

use Illuminate\Support\Facades\DB;
use App\Enums\CommonEnum;

class Nested {

    private $lft;
    private $rgt;
    private $level;
    private $checked;
    private $data;
    private $count;
    private $count_level;
    private $params;
    private $auth;



    public function __construct(array $params = [])
    {
        $this->params = $params;
        $this->data= null;
        $this->checked = null;
        $this->count = 0;
        $this->count_level = 0;
        $this->lft = null;
        $this->rgt = null;
        $this->level = null;
        $this->auth = auth(CommonEnum::API);    
    }

    public function get(){
        $table = $this->params['table'];
        $foreignKey = $this->params['foreignKey'];
        $pivotTable = $this->params['pivotTable'];

        // dd($table, $foreignKey, $pivotTable);

        $result = DB::table("$table as tb1")
        ->select('tb1.id',  'tb1.parent_id', 'tb1.lft', 'tb1.rgt', 'tb1.level')
        ->join("$pivotTable as tb2", 'tb1.id', '=', "tb2.{$foreignKey}")
        ->where('tb2.language_id', '=' , config('app.language_id'))->whereNull('tb1.deleted_at')
        ->orderBy('tb1.lft', 'asc')->get()->toArray();


        $this->data = $result;
    }

    public function set(){
        $arr = null;
        if(isset($this->data) && count($this->data)){
            foreach($this->data as $key => $val){
                $arr[$val->id][$val->parent_id] = 1;
                $arr[$val->parent_id][$val->id] = 1;
            }
        }
        return $arr;
    }

    public function recursive($start = 0, $arr = null){
        $this->lft[$start] = ++$this->count;
        $this->level[$start] = $this->count_level;
        if(isset($arr) && is_array($arr) && count($arr)){
            foreach($arr as $key => $val){
                if((isset($arr[$start][$key]) || isset($arr[$key][$start])) && (!isset($this->checked[$key][$start]) && !isset($this->checked[$start][$key]))){
                    $this->count_level++;
                    $this->checked[$start][$key] = 1;
                    $this->checked[$key][$start] = 1;
                    $this->recursive($key, $arr); 
                    $this->count_level--;
                }
            }
            $this->rgt[$start] = ++$this->count;
        }
    }

    public function action(){
        // dd($this->lft, $this->rgt, $this->level);
        if(isset($this->level) && is_array($this->level) && isset($this->lft) && is_array($this->lft) && isset($this->rgt) && is_array($this->rgt)){
            $data = null;
            foreach ($this->level as $key => $val) {
                if($key == 0 ) continue;
                $data[] = [
                    'id' => $key,
                    'lft' => $this->lft[$key],
                    'rgt' => $this->rgt[$key],
                    'level' => $this->level[$key],
                    'user_id' => $this->auth->user()->id,
                ];
            }
            if(isset($data) && is_array($data) && count($data)){
                DB::table($this->params['table'])->upsert($data, 'id',  ['lft', 'rgt', 'level']);
            }   
        }
    }
}