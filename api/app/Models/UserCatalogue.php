<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Traits\HasQuery;
class UserCatalogue extends Model
{
    use SoftDeletes, HasQuery;
    protected $relationable = [
        'users',
        'permissions',
    ];
    
    protected $fillable = [
        'name',
        'canonical',
        'publish',
    ];
    
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_catalogue_user');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_catalogue_permission' , 'user_catalogue_id', 'permission_id');
    }
    
    public function getRelationable(){
        return $this->relationable;
    }
}