<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Create (or reset) a UniGuide admin account from the terminal:
|   php artisan uniguide:make-admin admin@example.com
*/
Artisan::command('uniguide:make-admin {email} {--name=UniGuide Admin}', function (string $email) {
    $password = $this->secret('Password (min. 10 characters, letters and numbers)');
    if (strlen((string) $password) < 10) {
        $this->error('Password is too short.');

        return 1;
    }
    \App\Models\User::updateOrCreate(
        ['email' => $email],
        ['name' => $this->option('name'), 'password' => $password, 'role' => 'admin', 'is_active' => true, 'university_id' => null]
    );
    $this->info("Admin account ready: {$email}");
})->purpose('Create or reset a UniGuide admin account');
