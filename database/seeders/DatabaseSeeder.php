<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Creates the admin account used at /admin/login.
     * Set ADMIN_EMAIL and ADMIN_PASSWORD in .env before running:
     *   php artisan migrate:fresh --seed     (local: wipes everything)
     *   php artisan db:seed --force          (live: only adds the admin if missing)
     *
     * @return void
     */
    public function run()
    {
        $email = env('ADMIN_EMAIL', 'info@openworldit.com');
        $password = env('ADMIN_PASSWORD');
        $generated = false;

        if (!$password) {
            $password = Str::random(16);
            $generated = true;
        }

        $admin = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'Open World IT Admin', 'password' => Hash::make($password)]
        );

        if (!$admin->wasRecentlyCreated) {
            $this->command->info("Admin {$email} already exists - password not changed.");
            return;
        }

        $this->command->info("Admin created: {$email}");
        if ($generated) {
            $this->command->warn("ADMIN_PASSWORD is not set in .env, so a random password was generated: {$password}");
        }
    }
}
