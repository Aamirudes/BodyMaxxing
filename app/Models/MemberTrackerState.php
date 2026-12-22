<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberTrackerState extends Model
{
    protected $fillable = [
        'member_id',
        'tracker_data',
        'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'synced_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function decodedData(): ?array
    {
        if (! $this->tracker_data) {
            return null;
        }
        $data = json_decode($this->tracker_data, true);

        return is_array($data) ? $data : null;
    }
}

