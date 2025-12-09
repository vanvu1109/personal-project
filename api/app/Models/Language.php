<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Traits\HasQuery;
class Language extends Model
{
    use SoftDeletes, HasQuery;
    protected $relationable = [];
    
    protected $fillable = [
        'name',
        'canonical',
        'publish',
        'image',
        'is_default',
        'user_id',   
    ];
    
    public function getRelationable(){
        return $this->relationable;
    }
}