<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'dave@dave.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('aa123123!'),
                'phone' => '1234567890',
                'address' => '123 Admin Street',
                'job' => 'Administrator',
                'birth_day' => '1990-01-01',
                'degree' => 'Master',
                'experience' => '10 years',
                'profile_pic' => null,
                'is_admin' => true,
            ]
        );
    }
}
