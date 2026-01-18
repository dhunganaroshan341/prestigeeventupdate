<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@peakora.com'], // prevent duplicates
            [
                'name' => 'Admin',
                'dob' => '2000-10-10',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'avatar' => 'images/avatar-1.jpg',
            ]
        );
    }
}
