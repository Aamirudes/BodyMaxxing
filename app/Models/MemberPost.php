<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberPost extends Model
{
    protected $fillable = [
        'member_id', 'gym_id', 'caption', 'image_data', 'streak_badge', 'tag', 'likes_count',
    ];

    protected function casts(): array
    {
        return [
            'streak_badge' => 'integer',
            'likes_count' => 'integer',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gym_id');
    }
}
