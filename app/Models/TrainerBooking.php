<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainerBooking extends Model
{
    protected $fillable = [
        'booking_code', 'trainer_id', 'member_id', 'type', 'amount',
        'platform_fee', 'status', 'goal_note', 'video_url', 'coach_feedback',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'platform_fee' => 'float',
        ];
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
