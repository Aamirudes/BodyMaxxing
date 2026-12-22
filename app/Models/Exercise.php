<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Exercise extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'muscle_group',
        'secondary_muscles',
        'equipment',
        'difficulty',
        'movement_pattern',
        'tempo',
        'gif_url',
        'thumb_url',
        'form_cues',
        'mistakes',
        'is_default',
        'created_by_gym_id',
    ];

    protected function casts(): array
    {
        return [
            'form_cues' => 'array',
            'is_default' => 'boolean',
        ];
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_gym_id');
    }

    public function gifPublicUrl(): ?string
    {
        if (! $this->gif_url) {
            return null;
        }

        return str_starts_with($this->gif_url, 'http')
            ? $this->gif_url
            : url($this->gif_url);
    }

    public function thumbPublicUrl(): ?string
    {
        $src = $this->thumb_url ?: $this->gif_url;
        if (! $src) {
            return null;
        }

        return str_starts_with($src, 'http') ? $src : url($src);
    }

    public function toApiArray(): array
    {
        return [
            'id' => (string) $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'muscleGroup' => $this->muscle_group,
            'secondaryMuscles' => $this->secondary_muscles ?? '',
            'equipment' => $this->equipment,
            'difficulty' => $this->difficulty,
            'movementPattern' => $this->movement_pattern,
            'tempo' => $this->tempo ?: '2-1-2-0',
            'gifUrl' => $this->gifPublicUrl(),
            'thumbUrl' => $this->thumbPublicUrl(),
            'formCues' => $this->form_cues ?? [],
            'mistakes' => $this->mistakes ?? '',
            'isDefault' => (bool) $this->is_default,
            'isCustom' => $this->created_by_gym_id !== null,
        ];
    }
}
