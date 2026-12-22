<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'global_qr_url',
        'admin_upi_id',
        'admin_upi_name',
        'monthly_fee',
        'latest_app_version',
        'latest_apk_url',
    ];

    protected function casts(): array
    {
        return [
            'monthly_fee' => 'integer',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create([
            'global_qr_url' => null,
            'admin_upi_id' => config('gymbuds.defaults.upi_id'),
            'admin_upi_name' => config('gymbuds.defaults.upi_name', 'BodyMaxxing'),
            'monthly_fee' => (int) config('gymbuds.defaults.monthly_fee', 499),
            'latest_app_version' => config('gymbuds.defaults.app_version', '1.0.0'),
            'latest_apk_url' => config('gymbuds.defaults.apk_url', ''),
        ]);
    }

    public function buildUpiLink(?int $amount = null, string $note = 'BodyMaxxing Subscription'): ?string
    {
        if (! $this->admin_upi_id) {
            return null;
        }

        $params = [
            'pa' => $this->admin_upi_id,
            'pn' => $this->admin_upi_name ?: 'BodyMaxxing',
            'cu' => 'INR',
            'tn' => $note,
        ];

        if ($amount !== null && $amount > 0) {
            $params['am'] = number_format($amount, 2, '.', '');
        }

        return 'upi://pay?'.http_build_query($params);
    }

    public function qrPublicUrl(): ?string
    {
        if (! $this->global_qr_url) {
            return null;
        }

        return str_starts_with($this->global_qr_url, 'http')
            ? $this->global_qr_url
            : url($this->global_qr_url);
    }

    public function toApiArray(): array
    {
        return [
            '_id' => (string) $this->id,
            'globalQrUrl' => $this->qrPublicUrl() ?: 'https://via.placeholder.com/300?text=QR+Code',
            'adminUpiId' => $this->admin_upi_id ?? '',
            'adminUpiName' => $this->admin_upi_name ?: 'BodyMaxxing',
            'monthlyFee' => (int) $this->monthly_fee,
            'latestAppVersion' => $this->latest_app_version ?: '1.0.0',
            'latestApkUrl' => $this->latest_apk_url ?: '',
            'upiPayLink' => $this->buildUpiLink((int) $this->monthly_fee),
        ];
    }
}
