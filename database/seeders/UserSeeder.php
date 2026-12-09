<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@deranexa.com'],
            [
                'name'              => 'DeraNexa Admin',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );

        // Demo users
        User::factory(10)->create();
    }
}
