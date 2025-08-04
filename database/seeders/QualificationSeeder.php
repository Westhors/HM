<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QualificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('qualifications')->insert([
            [
                'title' => 'هندسة البرمجيات الشاملة وتسليم المنتجات',
                'association' => 'WSA Elite – WSA Consol – Pyramids Freight (TechStack)',
                'description' => "قمنا بتطوير ونشر عدة حلول برمجية معقدة في مجالات اللوجستيات والنقل وأتمتة الأعمال. شمل عملنا منصات ويب متكاملة، لوحات تحكم، تكامل مع أنظمة ERP، وأنظمة متعددة الأدوار ببنية تحتية قابلة للتوسع. ساعدت هذه الحلول بشكل كبير في تحسين سير العمل التشغيلي وزيادة التفاعل مع العملاء وتسهيل الأتمتة. قمنا بتطوير لوحات تحكم متقدمة لشركة Pyramids Freight مع تتبع وتقارير لوجستية في الوقت الفعلي. كما قمنا ببناء منصات B2B حديثة لشركات WSA Elite وWSA Consol مع دعم تسجيل دخول آمن، ودعم متعدد اللغات، وإدارة المستخدمين. تم دمج أدوات متقدمة للواجهة الخلفية مع بوابات أمامية قائمة على صلاحيات الأدوار. استخدمنا أحدث التقنيات مثل Laravel وNuxt.js وTailwindCSS وMySQL وواجهات RESTful.",
                'type' => 'Education',
                'from' => '2023-01-01',
                'to' => '2025-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'تطوير منصات التجارة الإلكترونية',
                'association' => 'تقنيات: Laravel, Vue.js, MySQL, Stripe, REST APIs, Bootstrap',
                'description' => "قمنا بتصميم وتطوير منصة تجارة إلكترونية قوية لمتجر 4eShopping، مُهيئة لعرض عدد كبير من المنتجات مع تجربة دفع سلسة وتصميم متجاوب مع الهواتف. تضمنت المنصة: كتالوج منتجات مخصص مع منطق تصفية متقدم، دعم متعدد اللغات والعملات، تكامل مع بوابات الدفع، لوحة تحكم لإدارة الطلبات والمخزون والمستخدمين، ووحدات تسويقية للكوبونات والحملات وتحسين محركات البحث (SEO).",
                'type' => 'Work',
                'from' => '2022-01-01',
                'to' => '2023-02-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

}
               