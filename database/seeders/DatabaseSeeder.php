<?php

namespace Database\\Seeders;

use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@spekehotel.com');
        $password = env('ADMIN_PASSWORD');

        if (!$password) {
            throw new \\RuntimeException('ADMIN_PASSWORD must be set before seeding the administrator account.');
        }

        // Create the initial administrator only once. Never overwrite a password
        // that the administrator has changed from the application.
        $exists = DB::table('users')->where('email', $email)->exists();

        if (!$exists) {
            DB::table('users')->insert([
                'name' => 'SPEKE Administrator',
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
