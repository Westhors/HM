<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert([
            [
                'name' => 'تطوير الويب',
                'description' => 'بناء تطبيقات ويب قابلة للتوسع وآمنة وعالية الأداء باستخدام أحدث الأطر مثل Laravel وNuxt.js.',
                'icon' => 'fa-solid fa-code',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'تطبيقات الموبايل',
                'description' => 'تطوير تطبيقات متعددة المنصات باستخدام Flutter وReact Native لكل من أندرويد وiOS.',
                'icon' => 'fa-solid fa-mobile-screen-button',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'تصميم واجهات وتجربة المستخدم',
                'description' => 'تصميم واجهات مستخدم جذابة وسهلة الاستخدام تعزز تجربة المستخدم وإمكانية الوصول.',
                'icon' => 'fa-solid fa-palette',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'تكامل واجهات البرمجة (API)',
                'description' => 'دمج آمن وفعال لخدمات الطرف الثالث وواجهات برمجة التطبيقات المخصصة (RESTful APIs).',
                'icon' => 'fa-solid fa-plug',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'حلول CRM وERP',
                'description' => 'أنظمة CRM وERP مخصصة لتبسيط عمليات عملك وتحسين الإنتاجية.',
                'icon' => 'fa-solid fa-briefcase',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'تطوير المتاجر الإلكترونية',
                'description' => 'بناء متاجر إلكترونية متكاملة مع بوابات دفع، تتبع الطلبات، ولوحات تحكم للإدارة.',
                'icon' => 'fa-solid fa-cart-shopping',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'أساسيات البرمجة',
                'description' => 'دورة برمجية تأسيسية باستخدام لغات مثل بايثون أو C++ أو جافاسكربت لبناء المنطق والهيكلة.',
                'icon' => 'fa-solid fa-terminal',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'تصميم الويب ومهارات الواجهة الأمامية',
                'description' => 'تدريب على HTML وCSS وجافاسكربت ومبادئ التصميم المتجاوب للمبتدئين والمستوى المتوسط.',
                'icon' => 'fa-solid fa-laptop-code',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'حلول الذكاء الاصطناعي للعملاء',
                'description' => 'تقديم حلول ذكية مدعومة بالذكاء الاصطناعي تشمل الشات بوت، أدوات الأتمتة، تحليلات البيانات، وتبسيط سير العمل.',
                'icon' => 'fa-solid fa-robot',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

}
