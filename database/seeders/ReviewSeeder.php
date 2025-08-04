<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('reviews')->insert([
            [
                'name' => 'جون دو',
                'job' => 'مهندس برمجيات',
                'description' => 'تجربة رائعة جدًا مع هذا الفريق. أنصح بالتعامل معهم بشدة!',
                'image' => 'reviews/john.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'سارة علي',
                'job' => 'مديرة مشاريع',
                'description' => 'تم التسليم في الوقت المحدد وتجاوزوا التوقعات. تواصل ممتاز طوال فترة العمل.',
                'image' => 'reviews/sara.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'محمد يوسف',
                'job' => 'صاحب عمل',
                'description' => 'فريق احترافي يقدم قيمة كبيرة. بالتأكيد سأتعامل معهم مرة أخرى.',
                'image' => 'reviews/mohamed.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

}
