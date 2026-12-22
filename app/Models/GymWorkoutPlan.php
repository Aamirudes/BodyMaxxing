<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GymWorkoutPlan extends Model
{
    protected $fillable = [
        'gym_id',
        'split_name',
        'day_of_week',
        'day_title',
        'exercises',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'exercises' => 'array',
            'is_active' => 'boolean',
            'day_of_week' => 'integer',
        ];
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gym_id');
    }

    public const DAY_NAMES = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    public const PRESET_SPLITS = [
        'Push Pull Legs' => [
            0 => ['Rest', []],
            1 => ['Push Day', ['Bench press', 'Overhead press', 'Incline dumbbell press', 'Lateral raise', 'Triceps pushdown', 'Cable chest fly']],
            2 => ['Pull Day', ['Lat pulldown', 'Barbell row', 'Seated cable row', 'Face pull', 'Barbell curl', 'Hammer curl']],
            3 => ['Leg Day', ['Back squat', 'Romanian deadlift', 'Leg press', 'Walking lunge', 'Leg curl', 'Standing calf raise']],
            4 => ['Push Day B', ['Incline barbell press', 'Dumbbell shoulder press', 'Pec deck fly', 'Cable lateral raise', 'Overhead triceps extension', 'Dips']],
            5 => ['Pull Day B', ['Conventional deadlift', 'Pull-up', 'One-arm dumbbell row', 'Rear delt fly', 'Incline dumbbell curl', 'Barbell shrug']],
            6 => ['Leg Day B', ['Front squat', 'Bulgarian split squat', 'Hip thrust', 'Leg extension', 'Seated calf raise', 'Plank']],
        ],
        'Bro Split' => [
            0 => ['Rest', []],
            1 => ['Chest Day', ['Bench press', 'Incline dumbbell press', 'Cable chest fly', 'Dips', 'Push-up', 'Pec deck fly']],
            2 => ['Back Day', ['Conventional deadlift', 'Pull-up', 'Barbell row', 'Lat pulldown', 'Seated cable row', 'Straight-arm pulldown']],
            3 => ['Shoulder Day', ['Overhead press', 'Dumbbell shoulder press', 'Lateral raise', 'Front raise', 'Rear delt fly', 'Face pull', 'Barbell shrug']],
            4 => ['Leg Day', ['Back squat', 'Leg press', 'Romanian deadlift', 'Leg extension', 'Leg curl', 'Standing calf raise']],
            5 => ['Arm Day', ['Barbell curl', 'Skull crusher', 'Hammer curl', 'Triceps pushdown', 'Preacher curl', 'Overhead triceps extension']],
            6 => ['Core & Cardio', ['Plank', 'Hanging leg raise', 'Cable crunch', 'Russian twist', 'Treadmill incline walk', 'Mountain climber']],
        ],
        'Upper Lower' => [
            0 => ['Rest', []],
            1 => ['Upper A', ['Bench press', 'Barbell row', 'Overhead press', 'Lat pulldown', 'Lateral raise', 'Biceps curl', 'Triceps pushdown']],
            2 => ['Lower A', ['Back squat', 'Romanian deadlift', 'Leg press', 'Leg curl', 'Standing calf raise', 'Plank']],
            3 => ['Rest & Mobility', ['Thoracic mobility', 'Cat-cow stretch']],
            4 => ['Upper B', ['Incline dumbbell press', 'Seated cable row', 'Dumbbell shoulder press', 'Pull-up', 'Face pull', 'Hammer curl', 'Skull crusher']],
            5 => ['Lower B', ['Conventional deadlift', 'Bulgarian split squat', 'Hip thrust', 'Leg extension', 'Seated calf raise', 'Hanging leg raise']],
            6 => ['Active Recovery', ['Cycling', 'Hamstring stretch', 'Hip flexor stretch']],
        ],
        'Full Body 3-Day' => [
            0 => ['Rest', []],
            1 => ['Full Body A', ['Back squat', 'Bench press', 'Barbell row', 'Overhead press', 'Plank', 'Standing calf raise']],
            2 => ['Rest', []],
            3 => ['Full Body B', ['Conventional deadlift', 'Incline dumbbell press', 'Lat pulldown', 'Dumbbell shoulder press', 'Leg curl', 'Hanging leg raise']],
            4 => ['Rest', []],
            5 => ['Full Body C', ['Front squat', 'Dumbbell bench press', 'Seated cable row', 'Lateral raise', 'Barbell curl', 'Triceps pushdown']],
            6 => ['Rest', []],
        ],
        'Beginner Foundation' => [
            0 => ['Rest', []],
            1 => ['Foundation A', ['Goblet squat', 'Machine chest press', 'Lat pulldown', 'Dumbbell shoulder press', 'Plank']],
            2 => ['Cardio & Core', ['Treadmill incline walk', 'Dead bug', 'Glute bridge', 'Cat-cow stretch']],
            3 => ['Foundation B', ['Leg press', 'Push-up', 'Seated cable row', 'Biceps curl', 'Triceps pushdown']],
            4 => ['Rest', []],
            5 => ['Foundation C', ['Bodyweight squat', 'Dumbbell bench press', 'One-arm dumbbell row', 'Lateral raise', 'Side plank']],
            6 => ['Mobility', ['Hamstring stretch', 'Hip flexor stretch', 'Shoulder dislocation stretch']],
        ],
        'Fat Loss & Conditioning' => [
            0 => ['Rest', []],
            1 => ['Upper Metabolic', ['Dumbbell bench press', 'Lat pulldown', 'Dumbbell shoulder press', 'Seated cable row', 'Kettlebell swing', 'Mountain climber']],
            2 => ['HIIT & Core', ['Burpee', 'Jump squat', 'Battle ropes', 'Hanging leg raise', 'Plank', 'Russian twist']],
            3 => ['Lower Strength', ['Goblet squat', 'Romanian deadlift', 'Walking lunge', 'Hip thrust', 'Leg curl', 'Standing calf raise']],
            4 => ['Steady Cardio', ['Treadmill incline walk', 'Cycling', 'Rowing machine']],
            5 => ['Full Body Circuit', ['Push-up', 'Pull-up', 'Kettlebell thruster', 'Box jump', 'Farmer walk', 'Ab wheel rollout']],
            6 => ['Active Walk', ['Walking', 'Hip flexor stretch', 'Foam roll recovery']],
        ],
    ];
}
