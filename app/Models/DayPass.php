<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DayPass extends Model
{
    protected $fillable = [
        'pass_code', 'member_id', 'gym_id', 'amount_paid', 'platform_fee',
        'payment_method', 'status', 'valid_date', 'redeemed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_paid' => 'float',
            'platform_fee' => 'float',
            'redeemed_at' => 'datetime',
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

    public function toApiArray(): array
    {
        return [
            'id' => (string) $this->id,
            'passCode' => $this->pass_code,
            'gymId' => (string) $this->gym_id,
            'gymName' => $this->gym?->gym_name ?? 'Partner Gym',
            'gymCity' => $this->gym?->gym_city,
            'amountPaid' => (float) $this->amount_paid,
            'platformFee' => (float) $this->platform_fee,
            'status' => $this->status,
            'validDate' => $this->valid_date,
            'redeemedAt' => $this->redeemed_at?->format('d M Y, h:i A'),
        ];
    }
}
