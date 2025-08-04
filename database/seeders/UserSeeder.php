<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'StarPlus Company',
            'email' => 'ahmedredasa3eed@gmail.com',
            'is_admin' => true, // Admin flag
            'birth_day' => '1990-01-01',
            'job' => 'Full-Stack Developer | Web, Mobile & IT Solutions',
            'phone' => '+1234567890',
            'address' => '123 Main St, City, Country',
            'degree' => 'Bachelor of Science in Computer Science',
            'experience' => '5 years of experience in web development',
            'profile_pic' => 'default-profile-pic.jpg', // Make sure this file exists in public/images or adjust path
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
            'password' => Hash::make('password'),
        ]);
    }
}
