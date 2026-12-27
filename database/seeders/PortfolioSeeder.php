<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@salahalomari.dev'],
            ['name' => 'صلاح العمري', 'password' => Hash::make('Admin@12345')]
        );

        Profile::firstOrCreate([], [
            'full_name' => 'صلاح العمري',
            'email' => 'admin@salahalomari.dev',
            'job_title' => 'مطور ويب وتطبيقات Laravel & Flutter',
            'phone' => '+967770000000',
            'location' => 'صنعاء، اليمن',
            'bio' => 'مطور برمجيات متخصص في بناء الأنظمة المتكاملة، واجهات الويب الحديثة، وتطبيقات الجوال.',
            'is_available_for_hire' => true,
        ]);

        Setting::firstOrCreate([], [
            'site_name' => 'صلاح العمري',
            'site_tagline' => 'بورتفوليو ولوحة إدارة محتوى متكاملة',
            'contact_email' => 'admin@salahalomari.dev',
            'contact_phone' => '+967770000000',
            'footer_text' => '© ' . date('Y') . ' صلاح العمري — جميع الحقوق محفوظة',
        ]);

        $erpCat = Category::firstOrCreate(['slug' => 'erp-systems'], [
            'name' => 'أنظمة متكاملة وERP',
            'description' => 'أنظمة إدارة موارد ومبيعات ومخزون.',
            'sort_order' => 1,
        ]);

        $webCat = Category::firstOrCreate(['slug' => 'web-apps'], [
            'name' => 'تطبيقات الويب والخدمات',
            'description' => 'منصات ويب ولوحات تحكم حديثة.',
            'sort_order' => 2,
        ]);

        Project::firstOrCreate(['slug' => 'sales-inventory-system'], [
            'category_id' => $erpCat->id,
            'title' => 'نظام إدارة المبيعات والمخزون',
            'summary' => 'إدارة الفواتير، الأصناف، الموردين، والتقارير.',
            'description' => 'نظام متكامل مبني بـ Laravel وMySQL لإدارة المتاجر والفروع.',
            'technologies' => ['Laravel', 'MySQL', 'REST API', 'Tailwind CSS'],
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        Project::firstOrCreate(['slug' => 'portfolio-cms-platform'], [
            'category_id' => $webCat->id,
            'title' => 'منصة البورتفوليو ولوحة التحكم',
            'summary' => 'إدارة المشاريع، المهارات، الخبرات، والرسائل عبر AJAX.',
            'description' => 'واجهة عربية RTL بهوية بيضاء وكحلية مع شفافية.',
            'technologies' => ['Laravel', 'Blade', 'AJAX', 'MySQL'],
            'is_featured' => true,
            'sort_order' => 2,
        ]);

        foreach ([
            ['name' => 'Laravel', 'category' => 'Backend', 'proficiency' => 92, 'sort_order' => 1],
            ['name' => 'PHP', 'category' => 'Backend', 'proficiency' => 90, 'sort_order' => 2],
            ['name' => 'MySQL', 'category' => 'Database', 'proficiency' => 88, 'sort_order' => 3],
            ['name' => 'Flutter', 'category' => 'Mobile', 'proficiency' => 82, 'sort_order' => 4],
        ] as $skill) {
            Skill::firstOrCreate(['name' => $skill['name']], $skill);
        }

        Experience::firstOrCreate(['company_name' => 'مشاريع حرة وأنظمة أعمال', 'role' => 'مطور أنظمة ويب'], [
            'location' => 'صنعاء',
            'start_date' => '2024-01-01',
            'is_current' => true,
            'description' => 'تطوير وصيانة أنظمة Laravel وواجهات الإدارة.',
        ]);

        Education::firstOrCreate(['institution' => 'جامعة الجزيرة', 'degree' => 'بكالوريوس تقنية معلومات'], [
            'field_of_study' => 'تطوير الأنظمة والبرمجيات',
            'start_date' => '2020-09-01',
            'description' => 'دراسة أساسيات البرمجة وقواعد البيانات وهندسة البرمجيات.',
        ]);

        Certificate::firstOrCreate(['title' => 'تطوير تطبيقات الويب بـ Laravel'], [
            'issuer' => 'برنامج تدريبي تطبيقي',
            'issue_date' => '2024-06-01',
            'description' => 'بناء تطبيقات MVC وRESTful APIs.',
        ]);

        SocialLink::firstOrCreate(['platform' => 'GitHub'], [
            'url' => 'https://github.com',
            'icon' => 'fa-brands fa-github',
            'sort_order' => 1,
        ]);

        ContactMessage::firstOrCreate(['email' => 'client@example.com', 'subject' => 'استفسار عن تطوير نظام'], [
            'name' => 'عميل تجريبي',
            'phone' => '+967770000001',
            'message' => 'رسالة تجريبية للتحقق من صندوق رسائل لوحة التحكم.',
            'status' => 'new',
        ]);
    }
}