<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Traits\HasQuery;
class PostCatalogue extends Model
{
    use SoftDeletes, HasQuery;
    protected $relationable = ['languages'];
    
    protected $fillable = [
        'parent_id',
        'user_id',
        'image',
        'album',
        'publish',
        'follow',
        'lft',
        'rgt',
        'level'
    ];

    public function languages(){
        return $this->belongsToMany(Language::class, 'post_catalogue_language')->withPivot([
            'name',
            'canonical',
            'description',
            'content',
            'meta_title',
            'meta_description',
            'meta_keyword',
        ])->withTimestamps();
    }
    
    public function getRelationable(){
        return $this->relationable;
    }
}