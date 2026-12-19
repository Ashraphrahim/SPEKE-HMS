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

        DB::table('users')->updateOrInsert(
            ['email' => $email],
            [
                'name' => 'SPEKE Administrator',
                'password' => Hash::make($password),
                'role' => 'admin',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
