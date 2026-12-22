<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $mobile = config('gymbuds.admin.mobile', 'admin');
        $email = config('gymbuds.admin.email');
        $password = config('gymbuds.admin.password');
        $name = config('gymbuds.admin.name', 'BodyMaxxing Admin');

        if (! $password) {
            $this->command?->warn('ADMIN_PASSWORD is not set in .env — skipping default admin creation. Set ADMIN_MOBILE, ADMIN_EMAIL, and ADMIN_PASSWORD in .env and re-run `php artisan db:seed`.');
        } else {
            User::query()->updateOrCreate(
                ['mobile' => $mobile],
                [
                    'role' => 'admin',
                    'owner_name' => $name,
                    'gym_name' => 'BodyMaxxing Platform',
                    'email' => $email ?: null,
                    'password' => Hash::make($password),
                    'status' => 'approved',
                    'is_locked' => false,
                ]
            );

            $this->command?->info("Admin account synced (mobile: {$mobile}, email: {$email}).");
        }

        Setting::current();
        $this->command?->info('Default global settings row ready.');

        $this->call(ExerciseLibrarySeeder::class);
    }
}
