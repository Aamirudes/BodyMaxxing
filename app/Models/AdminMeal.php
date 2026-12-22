<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminMeal extends Model
{
    public const CATEGORIES = ['Breakfast', 'Lunch', 'Snacks', 'Dinner'];

    protected $fillable = [
        'name',
        'category',
        'image_url',
        'serving_label',
        'calories',
        'protein_g',
        'carbs_g',
        'fat_g',
        'fiber_g',
        'show_from',
        'show_until',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'calories' => 'float',
            'protein_g' => 'float',
            'carbs_g' => 'float',
            'fat_g' => 'float',
            'fiber_g' => 'float',
            'is_active' => 'boolean',
        ];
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

    public function isVisibleAt(string $hhmm): bool
    {
        if (! $this->is_active) {
            return false;
        }
        $from = substr((string) ($this->show_from ?: '00:00'), 0, 5);
        $until = substr((string) ($this->show_until ?: '23:59'), 0, 5);

        if ($from <= $until) {
            return $hhmm >= $from && $hhmm <= $until;
        }

        // Overnight window (e.g., 22:00 to 02:00)
        return $hhmm >= $from || $hhmm <= $until;
    }

    public function toApiArray(string $currentHhmm = ''): array
    {
        return [
            'id' => (string) $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'imageUrl' => $this->imagePublicUrl(),
            'servingLabel' => $this->serving_label ?: '1 serving',
            'calories' => (float) $this->calories,
            'protein_g' => (float) $this->protein_g,
            'carbs_g' => (float) $this->carbs_g,
            'fat_g' => (float) $this->fat_g,
            'fiber_g' => (float) $this->fiber_g,
            'showFrom' => substr((string) ($this->show_from ?: '00:00'), 0, 5),
            'showUntil' => substr((string) ($this->show_until ?: '23:59'), 0, 5),
            'isVisibleNow' => $currentHhmm !== '' ? $this->isVisibleAt($currentHhmm) : (bool) $this->is_active,
            'isActive' => (bool) $this->is_active,
        ];
    }
}
