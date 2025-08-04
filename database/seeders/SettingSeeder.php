<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    DB::table('settings')->insert([
        'about_title' => 'شركة ستار بلس',
        'about_description' => '
            <h3>🚀 من نحن — نبذة عن الشركة</h3>
            <p>نحن فريق شغوف من مهندسي البرمجيات ومبتكري الحلول الرقمية، ملتزمون بتقديم حلول تقنية استثنائية تحقق قيمة حقيقية للأعمال.</p>

            <h4>✅ ماذا نقدم:</h4>
            <ul>
                <li><strong>🔧 تطوير برمجيات مخصصة</strong><br>
                    نقوم ببناء تطبيقات قابلة للتوسع وآمنة وسهلة الاستخدام مصممة خصيصًا لتلبية احتياجات الأعمال المختلفة.</li>

                <li><strong>🚚 منصات اللوجستيات والنقل</strong><br>
                    من التتبع اللحظي لإدارة الأسطول، نقوم برقمنة سير عمل اللوجستيات المعقد.</li>

                <li><strong>📊 لوحات التحكم والتقارير المؤسسية</strong><br>
                    لوحات تحكم مرئية غنية بالبيانات لمتابعة مؤشرات الأداء واتخاذ قرارات أعمال ذكية.</li>

                <li><strong>🌍 أنظمة متعددة اللغات والأدوار</strong><br>
                    أنظمة مصممة لمستخدمين متنوعين مع دعم متعدد اللغات وإدارة صلاحيات مرنة.</li>

                <li><strong>🤖 أدوات مدعومة بالذكاء الاصطناعي</strong><br>
                    أتمتة ذكية باستخدام التعلم الآلي، الشات بوت، وأنظمة دعم اتخاذ القرار.</li>

                <li><strong>🔄 تكامل الأنظمة وتطوير واجهات برمجة التطبيقات</strong><br>
                    تكامل سلس مع أنظمة CRM وERP وواجهات برمجة التطبيقات الخارجية لبيئة متصلة بالكامل.</li>
            </ul>
        ',
        'about_photo' => '/import/assets/company.png',
        'fb_url' => 'https://www.facebook.com/starplusacademy2019',
        'github_url' => 'https://github.com',
        'freelance_url' => '#li',
        'cv_url' => '#cv',
        'video_url' => '#video',
        'linkedin_url' => 'https://www.linkedin.com/company/107930109/admin/dashboard/',
        'contact_mail' => 'ahmedyhaya91@gmail.com',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

}
