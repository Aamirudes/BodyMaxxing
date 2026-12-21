<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminCode extends Model
{
    protected $fillable = [
        'code',
        'is_used',
        'used_by_user_id',
        'created_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'is_used' => 'boolean',
        ];
    }

    public function usedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'used_by_user_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function toApiArray(): array
    {
        return [
            '_id' => (string) $this->id,
            'id' => (string) $this->id,
            'code' => $this->code,
            'isUsed' => (bool) $this->is_used,
            'usedBy' => $this->usedBy ? [
                '_id' => (string) $this->usedBy->id,
                'gymName' => $this->usedBy->gym_name,
                'ownerName' => $this->usedBy->owner_name,
            ] : null,
            'createdBy' => (string) $this->created_by_user_id,
            'createdAt' => $this->created_at?->toISOString(),
        ];
    }
}
