<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role',
        'gym_name',
        'gym_address',
        'gym_city',
        'gym_pincode',
        'gym_latitude',
        'gym_longitude',
        'monthly_membership_fee',
        'day_pass_price',
        'day_pass_enabled',
        'owner_name',
        'mobile',
        'email',
        'password',
        'reset_otp',
        'reset_otp_expiry',
        'payment_proof_url',
        'identity_proof_url',
        'upi_id',
        'upi_qr_url',
        'online_discount_flat',
        'activation_date',
        'expiry_date',
        'is_locked',
        'renewal_pending',
        'renewal_payment_proof_url',
        'renewal_expected_fee',
        'renewal_requested_at',
        'status',
        'owner_referral_code',
        'referred_by_owner_id',
        'successful_owner_referrals',
        'is_free_trial',
        'applied_admin_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'reset_otp',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'reset_otp_expiry' => 'datetime',
            'activation_date' => 'datetime',
            'expiry_date' => 'datetime',
            'renewal_requested_at' => 'datetime',
            'is_locked' => 'boolean',
            'renewal_pending' => 'boolean',
            'is_free_trial' => 'boolean',
            'successful_owner_referrals' => 'integer',
            'renewal_expected_fee' => 'integer',
            'online_discount_flat' => 'float',
            'gym_latitude' => 'float',
            'gym_longitude' => 'float',
            'monthly_membership_fee' => 'integer',
            'day_pass_price' => 'integer',
            'day_pass_enabled' => 'boolean',
        ];
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'gym_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'gym_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'gym_id');
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_by_owner_id');
    }

    public function syncLockStatus(): bool
    {
        if ($this->role === 'owner' && $this->expiry_date && $this->expiry_date->isPast() && ! $this->is_locked) {
            $this->is_locked = true;
            $this->save();
        }

        return (bool) $this->is_locked;
    }

    public function referralDiscountPercent(): int
    {
        return min(100, max(0, ((int) $this->successful_owner_referrals) * 10));
    }

    public function renewalFeeFor(int $baseFee): int
    {
        $discount = $this->referralDiscountPercent();

        return (int) round($baseFee * (1 - $discount / 100));
    }

    public function toApiArray(): array
    {
        return [
            '_id' => (string) $this->id,
            'id' => (string) $this->id,
            'role' => $this->role,
            'gymName' => $this->gym_name,
            'gymAddress' => $this->gym_address,
            'gymCity' => $this->gym_city,
            'gymPincode' => $this->gym_pincode,
            'gymLatitude' => $this->gym_latitude !== null ? (float) $this->gym_latitude : null,
            'gymLongitude' => $this->gym_longitude !== null ? (float) $this->gym_longitude : null,
            'monthlyMembershipFee' => $this->monthly_membership_fee !== null ? (int) $this->monthly_membership_fee : null,
            'ownerName' => $this->owner_name,
            'mobile' => $this->mobile,
            'email' => $this->email,
            'paymentProofUrl' => $this->payment_proof_url ? url($this->payment_proof_url) : null,
            'identityProofUrl' => $this->identity_proof_url ? url($this->identity_proof_url) : null,
            'upiId' => $this->upi_id,
            'upiQrUrl' => $this->upi_qr_url ? url($this->upi_qr_url) : null,
            'onlineDiscountFlat' => (float) ($this->online_discount_flat ?? 0),
            'activationDate' => $this->activation_date?->toISOString(),
            'expiryDate' => $this->expiry_date?->toISOString(),
            'isLocked' => (bool) $this->is_locked,
            'renewalRequest' => [
                'isPending' => (bool) $this->renewal_pending,
                'paymentProofUrl' => $this->renewal_payment_proof_url ? url($this->renewal_payment_proof_url) : null,
                'expectedFee' => $this->renewal_expected_fee,
                'requestedAt' => $this->renewal_requested_at?->toISOString(),
            ],
            'status' => $this->status,
            'ownerReferralCode' => $this->owner_referral_code,
            'referredByOwner' => $this->referred_by_owner_id ? (string) $this->referred_by_owner_id : null,
            'successfulOwnerReferrals' => (int) $this->successful_owner_referrals,
            'isFreeTrial' => (bool) $this->is_free_trial,
            'appliedAdminCode' => $this->applied_admin_code,
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
