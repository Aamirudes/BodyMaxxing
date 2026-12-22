<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = [
        'gym_id',
        'name',
        'whatsapp_number',
        'email',
        'password',
        'is_solo',
        'joining_date',
        'expiry_date',
        'member_token',
        'referral_code',
        'referred_by_member_id',
        'history',
        'pt_balance',
        'assigned_trainer',
        'pt_history',
        'streak_current',
        'streak_max',
        'streak_last_check_in',
        'weekly_xp',
        'total_xp',
        'league_tier',
        'streak_freezes',
        'streak_freeze_used_at',
        'steps_today',
        'steps_date',
        'wearable_source',
        'last_health_sync_at',
        'ghost_mode',
        'prs',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_solo' => 'boolean',
            'joining_date' => 'datetime',
            'expiry_date' => 'datetime',
            'streak_last_check_in' => 'datetime',
            'streak_freeze_used_at' => 'datetime',
            'last_health_sync_at' => 'datetime',
            'weekly_xp' => 'integer',
            'total_xp' => 'integer',
            'streak_freezes' => 'integer',
            'steps_today' => 'integer',
            'history' => 'array',
            'pt_history' => 'array',
            'prs' => 'array',
            'ghost_mode' => 'boolean',
            'pt_balance' => 'integer',
            'streak_current' => 'integer',
            'streak_max' => 'integer',
        ];
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gym_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'member_id');
    }

    public function isSolo(): bool
    {
        return (bool) $this->is_solo || $this->gym_id === null;
    }

    public function isActive(): bool
    {
        if ($this->isSolo()) {
            return true;
        }

        return $this->expiry_date && $this->expiry_date->isFuture();
    }

    public function toApiArray(bool $includeHistories = true): array
    {
        $data = [
            '_id' => (string) $this->id,
            'id' => (string) $this->id,
            'gymId' => $this->gym_id ? (string) $this->gym_id : null,
            'isSolo' => $this->isSolo(),
            'name' => $this->name,
            'email' => $this->email,
            'whatsappNumber' => $this->whatsapp_number,
            'joiningDate' => $this->joining_date?->toISOString(),
            'expiryDate' => $this->expiry_date?->toISOString(),
            'memberToken' => $this->member_token,
            'referralCode' => $this->referral_code,
            'referredBy' => $this->referred_by_member_id ? (string) $this->referred_by_member_id : null,
            'ptBalance' => (int) $this->pt_balance,
            'assignedTrainer' => $this->assigned_trainer ?? '',
            'streak' => [
                'current' => (int) $this->streak_current,
                'max' => (int) $this->streak_max,
                'lastCheckIn' => $this->streak_last_check_in?->toISOString(),
            ],
            'ghostMode' => (bool) $this->ghost_mode,
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
        ];

        if ($includeHistories) {
            $data['history'] = $this->history ?? [];
            $data['ptHistory'] = $this->pt_history ?? [];
            $data['prs'] = $this->prs ?? [];
        }

        return $data;
    }
}
