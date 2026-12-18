<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hopebridge.org'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('Password123!'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'fundraiser1@hopebridge.org'],
            [
                'name' => 'Fundraiser One',
                'password' => Hash::make('Password123!'),
                'role' => 'fundraiser',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'fundraiser2@hopebridge.org'],
            [
                'name' => 'Fundraiser Two',
                'password' => Hash::make('Password123!'),
                'role' => 'fundraiser',
                'email_verified_at' => now(),
            ]
        );
    }
}