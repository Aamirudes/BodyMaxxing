<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DropshipOrder extends Model
{
    protected $fillable = [
        'order_code', 'member_id', 'gym_id', 'dropship_product_id', 'product_name',
        'amount', 'owner_commission', 'status', 'shipping_address', 'phone',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'owner_commission' => 'float',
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
