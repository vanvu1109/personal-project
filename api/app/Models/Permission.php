<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Traits\HasQuery;
class Permission extends Model
{
    use SoftDeletes, HasQuery;

    protected $relationable = [
        'user_catalogues',
    ];

    public function user_catalogues(): BelongsToMany
    {
        return $this->belongsToMany(UserCatalogue::class, 'user_catalogue_permission' );
    }
    
    protected $fillable = [
        'name',
        'canonical',
        'module',
        'publish',
    ];
    

    public function getRelationable(){
        return $this->relationable;
    }
}