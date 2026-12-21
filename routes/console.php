<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('gymbuds:lock-expired-owners', function () {
    $count = User::query()
        ->where('role', 'owner')
        ->whereNotNull('expiry_date')
        ->where('expiry_date', '<', now())
        ->where('is_locked', false)
        ->update(['is_locked' => true]);

    $this->info("Locked {$count} expired gym owner(s).");
})->purpose('Auto-lock gym owners whose subscription has expired');

Schedule::command('gymbuds:lock-expired-owners')->daily();
