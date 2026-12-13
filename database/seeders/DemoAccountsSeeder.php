<?php

namespace Database\Seeders;

use App\Models\University;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo accounts for local testing and the project presentation ONLY.
 * Run: php artisan db:seed --class=DemoAccountsSeeder
 * Never run this on a public server (the password is public).
 */
class DemoAccountsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command->error('Demo accounts are not allowed in production. Use php artisan uniguide:make-admin instead.');

            return;
        }

        User::updateOrCreate(['email' => 'admin@uniguide.test'], [
            'name' => 'UniGuide Reviewer', 'password' => 'password', 'role' => 'admin', 'is_active' => true,
        ]);

        $uob = University::where('name', 'University of Bahrain')->first();
        if ($uob) {
            User::updateOrCreate(['email' => 'uob@uniguide.test'], [
                'name' => 'UoB Representative', 'password' => 'password', 'role' => 'university',
                'university_id' => $uob->id, 'is_active' => true,
            ]);
        }

        $this->command->info('Demo accounts: admin@uniguide.test / uob@uniguide.test (password: password)');
    }
}
