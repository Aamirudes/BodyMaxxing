<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreOrder extends Model
{
    public const STATUSES = ['pending', 'ready', 'completed', 'cancelled'];

    public const PAYMENT_STATUSES = ['unpaid', 'verification_pending', 'paid'];

    protected $fillable = [
        'order_code',
        'gym_id',
        'member_id',
        'product_id',
        'product_name',
        'product_type',
        'product_image_url',
        'variant_label',
        'unit_price',
        'discount_amount',
        'quantity',
        'total_amount',
        'fulfillment',
        'payment_method',
        'payment_status',
        'utr_number',
        'notes',
        'status',
        'pt_credited',
        'picked_up_at',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'float',
            'discount_amount' => 'float',
            'quantity' => 'integer',
            'total_amount' => 'float',
            'pt_credited' => 'boolean',
            'picked_up_at' => 'datetime',
        ];
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gym_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Pending Pickup',
            'ready' => 'Ready at Desk',
            'completed' => 'Picked Up',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    public function toApiArray(): array
    {
        return [
            'id' => (string) $this->id,
            'orderCode' => $this->order_code,
            'productId' => $this->product_id ? (string) $this->product_id : null,
            'productName' => $this->product_name,
            'productType' => $this->product_type,
            'productImageUrl' => $this->product_image_url
                ? (str_starts_with($this->product_image_url, 'http') ? $this->product_image_url : url($this->product_image_url))
                : null,
            'variantLabel' => $this->variant_label,
            'unitPrice' => (float) $this->unit_price,
            'discountAmount' => (float) ($this->discount_amount ?? 0),
            'quantity' => (int) $this->quantity,
            'totalAmount' => (float) $this->total_amount,
            'fulfillment' => $this->fulfillment,
            'paymentMethod' => $this->payment_method,
            'paymentStatus' => $this->payment_status,
            'utrNumber' => $this->utr_number,
            'notes' => $this->notes,
            'status' => $this->status,
            'statusLabel' => $this->statusLabel(),
            'pickedUpAt' => $this->picked_up_at?->format('d M Y, h:i A'),
            'createdAt' => $this->created_at?->format('d M Y, h:i A'),
            'createdIso' => $this->created_at?->toISOString(),
        ];
    }
}
