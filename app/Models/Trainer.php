<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trainer extends Model
{
    protected $fillable = [
        'gym_id', 'name', 'specialty', 'certification', 'experience_years',
        'rating', 'monthly_price', 'form_check_price', 'whatsapp', 'bio',
        'avatar_emoji', 'is_verified', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'experience_years' => 'integer',
            'rating' => 'float',
            'monthly_price' => 'integer',
            'form_check_price' => 'integer',
            'is_verified' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gym_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(TrainerBooking::class);
    }

    public function toApiArray(): array
    {
        return [
            'id' => (string) $this->id,
            'gymId' => $this->gym_id ? (string) $this->gym_id : null,
            'gymName' => $this->gym?->gym_name ?? 'Independent Coach',
            'name' => $this->name,
            'specialty' => $this->specialty,
            'certification' => $this->certification,
            'experienceYears' => (int) $this->experience_years,
            'rating' => (float) $this->rating,
            'monthlyPrice' => (int) $this->monthly_price,
            'formCheckPrice' => (int) $this->form_check_price,
            'whatsapp' => $this->whatsapp,
            'waPhone' => preg_replace('/[^0-9]/', '', (string) $this->whatsapp),
            'bio' => $this->bio,
            'avatarEmoji' => $this->avatar_emoji ?: '💪',
            'isVerified' => (bool) $this->is_verified,
        ];
    }
}
