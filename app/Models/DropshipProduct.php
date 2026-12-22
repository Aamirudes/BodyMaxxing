<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DropshipProduct extends Model
{
    protected $fillable = [
        'name', 'brand', 'category', 'image_url', 'mrp', 'price',
        'owner_commission_pct', 'auth_batch_code', 'description', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'mrp' => 'float',
            'price' => 'float',
            'owner_commission_pct' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'id' => (string) $this->id,
            'name' => $this->name,
            'brand' => $this->brand,
            'category' => $this->category,
            'imageUrl' => $this->image_url ? (str_starts_with($this->image_url, 'http') ? $this->image_url : url($this->image_url)) : null,
            'mrp' => (float) $this->mrp,
            'price' => (float) $this->price,
            'ownerCommissionPct' => (float) $this->owner_commission_pct,
            'authBatchCode' => $this->auth_batch_code,
            'description' => $this->description,
        ];
    }
}
