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

    // Every name matches the exact Title-Case name inside full_exercises.json (1,324 dataset)
    public const PRESET_SPLITS = [
        'Push Pull Legs' => [
            0 => ['Rest', []],
            1 => ['Push Day', ['Barbell Bench Press', 'Barbell Seated Overhead Press', 'Dumbbell Incline Bench Press', 'Dumbbell Lateral Raise', 'Cable Triceps Pushdown (V-Bar)', 'Cable Middle Fly']],
            2 => ['Pull Day', ['Cable Lat Pulldown Full Range Of Motion', 'Barbell Bent Over Row', 'Cable Seated Row', 'Barbell Curl', 'Dumbbell Hammer Curl']],
            3 => ['Leg Day', ['Barbell Full Squat', 'Barbell Romanian Deadlift', 'Sled 45° Leg Press (Side Pov)', 'Walking Lunge', 'Lever Lying Leg Curl', 'Lever Standing Calf Raise']],
            4 => ['Push Day B', ['Barbell Incline Bench Press', 'Dumbbell Seated Shoulder Press', 'Lever Seated Fly', 'Cable Lateral Raise', 'Dumbbell Standing Triceps Extension', 'Chest Dip']],
            5 => ['Pull Day B', ['Barbell Deadlift', 'Pull-Up', 'Dumbbell One Arm Bent-Over Row', 'Dumbbell Rear Fly', 'Dumbbell Incline Curl', 'Barbell Shrug']],
            6 => ['Leg Day B', ['Barbell Front Squat', 'Barbell Single Leg Split Squat', 'Lever Leg Extension', 'Lever Seated Leg Curl', 'Lever Seated Calf Raise', 'Weighted Front Plank']],
        ],
        'Bro Split' => [
            0 => ['Rest', []],
            1 => ['Chest Day', ['Barbell Bench Press', 'Dumbbell Incline Bench Press', 'Cable Middle Fly', 'Chest Dip', 'Push-Up', 'Lever Seated Fly']],
            2 => ['Back Day', ['Barbell Deadlift', 'Pull-Up', 'Barbell Bent Over Row', 'Cable Lat Pulldown Full Range Of Motion', 'Cable Seated Row', 'Cable Straight Arm Pulldown']],
            3 => ['Shoulder Day', ['Barbell Seated Overhead Press', 'Dumbbell Seated Shoulder Press', 'Dumbbell Lateral Raise', 'Dumbbell Front Raise', 'Dumbbell Rear Fly', 'Barbell Shrug']],
            4 => ['Leg Day', ['Barbell Full Squat', 'Barbell Romanian Deadlift', 'Lever Leg Extension', 'Lever Lying Leg Curl', 'Lever Standing Calf Raise']],
            5 => ['Arm Day', ['Barbell Curl', 'Barbell Lying Triceps Extension Skull Crusher', 'Dumbbell Hammer Curl', 'Cable Triceps Pushdown (V-Bar)', 'Barbell Preacher Curl', 'Cable High Pulley Overhead Tricep Extension']],
            6 => ['Core & Cardio', ['Weighted Front Plank', 'Hanging Leg Hip Raise', 'Cable Kneeling Crunch', 'Russian Twist', 'Walking On Incline Treadmill', 'Mountain Climber']],
        ],
        'Upper Lower' => [
            0 => ['Rest', []],
            1 => ['Upper A', ['Barbell Bench Press', 'Barbell Bent Over Row', 'Barbell Seated Overhead Press', 'Cable Lat Pulldown Full Range Of Motion', 'Dumbbell Lateral Raise', 'Barbell Curl', 'Cable Triceps Pushdown (V-Bar)']],
            2 => ['Lower A', ['Barbell Full Squat', 'Barbell Romanian Deadlift', 'Lever Lying Leg Curl', 'Lever Standing Calf Raise', 'Weighted Front Plank']],
            3 => ['Rest & Mobility', ['Spine Stretch', 'Hamstring Stretch']],
            4 => ['Upper B', ['Dumbbell Incline Bench Press', 'Cable Seated Row', 'Dumbbell Seated Shoulder Press', 'Pull-Up', 'Dumbbell Hammer Curl', 'Barbell Lying Triceps Extension Skull Crusher']],
            5 => ['Lower B', ['Barbell Deadlift', 'Dumbbell Rear Lunge', 'Lever Leg Extension', 'Lever Seated Calf Raise', 'Hanging Leg Hip Raise']],
            6 => ['Active Recovery', ['Stationary Bike Run V. 3', 'Hamstring Stretch']],
        ],
        'Full Body 3-Day' => [
            0 => ['Rest', []],
            1 => ['Full Body A', ['Barbell Full Squat', 'Barbell Bench Press', 'Barbell Bent Over Row', 'Barbell Seated Overhead Press', 'Weighted Front Plank']],
            2 => ['Rest', []],
            3 => ['Full Body B', ['Barbell Deadlift', 'Dumbbell Incline Bench Press', 'Cable Lat Pulldown Full Range Of Motion', 'Dumbbell Seated Shoulder Press', 'Lever Lying Leg Curl']],
            4 => ['Rest', []],
            5 => ['Full Body C', ['Barbell Front Squat', 'Dumbbell Bench Press', 'Cable Seated Row', 'Dumbbell Lateral Raise', 'Barbell Curl', 'Cable Triceps Pushdown (V-Bar)']],
            6 => ['Rest', []],
        ],
        'Beginner Foundation' => [
            0 => ['Rest', []],
            1 => ['Foundation A', ['Dumbbell Goblet Squat', 'Lever Chest Press', 'Cable Lat Pulldown Full Range Of Motion', 'Dumbbell Seated Shoulder Press', 'Weighted Front Plank']],
            2 => ['Cardio & Core', ['Walking On Incline Treadmill', 'Dead Bug', 'Low Glute Bridge On Floor', 'Spine Stretch']],
            3 => ['Foundation B', ['Push-Up', 'Cable Seated Row', 'Dumbbell Biceps Curl', 'Cable Pushdown (With Rope Attachment)']],
            4 => ['Rest', []],
            5 => ['Foundation C', ['Dumbbell Bench Press', 'Dumbbell One Arm Bent-Over Row', 'Dumbbell Lateral Raise', 'Bodyweight Incline Side Plank']],
            6 => ['Mobility', ['Hamstring Stretch', 'Chest And Front Of Shoulder Stretch']],
        ],
        'Fat Loss & Conditioning' => [
            0 => ['Rest', []],
            1 => ['Upper Metabolic', ['Dumbbell Bench Press', 'Cable Lat Pulldown Full Range Of Motion', 'Dumbbell Seated Shoulder Press', 'Cable Seated Row', 'Kettlebell Swing', 'Mountain Climber']],
            2 => ['HIIT & Core', ['Burpee', 'Jump Squat', 'Battling Ropes', 'Hanging Leg Hip Raise', 'Weighted Front Plank', 'Russian Twist']],
            3 => ['Lower Strength', ['Dumbbell Goblet Squat', 'Dumbbell Romanian Deadlift', 'Walking Lunge', 'Lever Lying Leg Curl', 'Lever Standing Calf Raise']],
            4 => ['Steady Cardio', ['Walking On Incline Treadmill', 'Stationary Bike Run V. 3', 'Jump Rope']],
            5 => ['Full Body Circuit', ['Push-Up', 'Pull-Up', 'Kettlebell Thruster', 'Farmers Walk', 'Wheel Rollerout']],
            6 => ['Active Walk', ['Walking On Incline Treadmill', 'Hamstring Stretch', 'Roller Back Stretch']],
        ],
    ];
}
