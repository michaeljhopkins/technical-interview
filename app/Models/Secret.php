<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $uri
 * @property string|null $message
 * @property \Illuminate\Support\Carbon $read_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Secret newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Secret newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Secret query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Secret whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Secret whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Secret whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Secret whereReadAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Secret whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Secret whereUri($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Secret whereUserId($value)
 * @mixin \Eloquent
 */
class Secret extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }
}
