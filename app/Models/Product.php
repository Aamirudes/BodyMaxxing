<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'gym_id',
        'name',
        'description',
        'image_url',
        'price',
        'type',
        'pt_sessions',
        'quantity',
        'variants',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'pt_sessions' => 'integer',
            'quantity' => 'integer',
            'variants' => 'array',
        ];
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gym_id');
    }

    public function imagePublicUrl(): ?string
    {
        if (! $this->image_url) {
            return null;
        }

        return str_starts_with($this->image_url, 'http')
            ? $this->image_url
            : url($this->image_url);
    }

    public function toApiArray(): array
    {
        return [
            '_id' => (string) $this->id,
            'id' => (string) $this->id,
            'gymId' => (string) $this->gym_id,
            'name' => $this->name,
            'description' => $this->description ?? '',
            'imageUrl' => $this->imagePublicUrl(),
            'price' => (float) $this->price,
            'type' => $this->type,
            'ptSessions' => (int) $this->pt_sessions,
            'quantity' => (int) $this->quantity,
            'variants' => $this->variants ?? [],
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
