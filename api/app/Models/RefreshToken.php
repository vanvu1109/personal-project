<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class RefreshToken extends Model
{
    protected $fillable = [
        'refresh_token',
        'user_id',
        'expires_at',
        'was_used',
        'is_revoked',
    ];

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}