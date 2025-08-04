<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('skills')->insert([
            [
                'name' => 'Laravel',
                'percent' => 95,
                'color' => '#3B82F6', // Blue
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Nuxt.js',
                'percent' => 90,
                'color' => '#10B981', // Green
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Node.js',
                'percent' => 85,
                'color' => '#FACC15', // Yellow
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Flutter',
                'percent' => 80,
                'color' => '#8B5CF6', // Purple
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'React Native',
                'percent' => 75,
                'color' => '#EF4444', // Red
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'CRM Systems',
                'percent' => 90,
                'color' => '#F97316', // Orange
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'RESTful API Design',
                'percent' => 95,
                'color' => '#6B7280', // Gray
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TailwindCSS / UI UX',
                'percent' => 88,
                'color' => '#0EA5E9', // Light Blue
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'MySQL & Database Architecture',
                'percent' => 92,
                'color' => '#22C55E', // Light Green
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Multi-role System Development',
                'percent' => 90,
                'color' => '#EF4444', // Red
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
