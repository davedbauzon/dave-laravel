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
                'name' => 'Krayven Bauzon',
                'password' => Hash::make('aa123123!'),
                'phone' => '+639554003607',
                'address' => 'Angeles City, Philippines',
                'job' => 'Administrator',
                'birth_day' => '1996-07-16',
                'degree' => 'Bachelor',
                'experience' => '7',
                'profile_pic' => null,
                'is_admin' => true,
            ]
        );
    }
}
