<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SetupPortfolioDatabase extends Command
{
    protected $signature = 'app:setup-database {--seed : Run PortfolioSeeder after migrating}';
    protected $description = 'Write database migrations, Eloquent models, and PortfolioSeeder';

    public function handle(): int
    {
        $this->writeMigrations();
        $this->writeModels();
        $this->writeSeeder();

        $this->info('DATABASE_FILES_OK');

        if ($this->option('seed')) {
            Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
            $this->line(Artisan::output());
        }

        return self::SUCCESS;
    }

    private function removeMatchingMigrations(string $pattern): void
    {
        foreach (glob(database_path('migrations/' . $pattern)) ?: [] as $file) {
            @unlink($file);
        }
    }

    private function writeFile(string $relativePath, string $content): void
    {
        $fullPath = base_path($relativePath);
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($fullPath, $content);
    }

    private function writeMigrations(): void
    {
        $this->removeMatchingMigrations('*_create_admins_table.php');
        $this->removeMatchingMigrations('*_create_profiles_table.php');
        $this->removeMatchingMigrations('*_create_categories_table.php');
        $this->removeMatchingMigrations('*_create_projects_table.php');
        $this->removeMatchingMigrations('*_create_skills_table.php');
        $this->removeMatchingMigrations('*_create_experiences_table.php');
        $this->removeMatchingMigrations('*_create_educations_table.php');
        $this->removeMatchingMigrations('*_create_certificates_table.php');
        $this->removeMatchingMigrations('*_create_social_links_table.php');
        $this->removeMatchingMigrations('*_create_contact_messages_table.php');
        $this->removeMatchingMigrations('*_create_settings_table.php');

        $migrations = [
            'database/migrations/2026_01_01_000001_create_admins_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
PHP,
            'database/migrations/2026_01_01_000002_create_profiles_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('job_title')->nullable();
            $table->string('phone')->nullable();
            $table->string('location')->nullable();
            $table->text('bio')->nullable();
            $table->string('avatar')->nullable();
            $table->string('cv_file')->nullable();
            $table->boolean('is_available_for_hire')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
PHP,
            'database/migrations/2026_01_01_000003_create_categories_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
PHP,
            'database/migrations/2026_01_01_000004_create_projects_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('summary')->nullable();
            $table->text('description')->nullable();
            $table->json('technologies')->nullable();
            $table->string('image')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('repo_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
PHP,
            'database/migrations/2026_01_01_000005_create_skills_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedTinyInteger('proficiency')->default(80);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
PHP,
            'database/migrations/2026_01_01_000006_create_experiences_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('role');
            $table->string('location')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
PHP,
            'database/migrations/2026_01_01_000007_create_educations_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->string('institution');
            $table->string('degree');
            $table->string('field_of_study')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};
PHP,
            'database/migrations/2026_01_01_000008_create_certificates_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('issuer');
            $table->date('issue_date')->nullable();
            $table->string('credential_url')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
PHP,
            'database/migrations/2026_01_01_000009_create_social_links_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform', 50);
            $table->string('url');
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_links');
    }
};
PHP,
            'database/migrations/2026_01_01_000010_create_contact_messages_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->string('status', 20)->default('new');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
PHP,
            'database/migrations/2026_01_01_000011_create_settings_table.php' => <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('صلاح العمري');
            $table->string('site_tagline')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('footer_text')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
PHP,
        ];

        foreach ($migrations as $path => $content) {
            $this->writeFile($path, $content);
        }
    }

    private function writeModels(): void
    {
        $models = [
            'app/Models/Admin.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
}
PHP,
            'app/Models/Profile.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'full_name', 'email', 'job_title', 'phone', 'location',
        'bio', 'avatar', 'cv_file', 'is_available_for_hire',
    ];

    protected function casts(): array
    {
        return ['is_available_for_hire' => 'boolean'];
    }
}
PHP,
            'app/Models/Category.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'sort_order'];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
PHP,
            'app/Models/Project.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'summary', 'description',
        'technologies', 'image', 'demo_url', 'repo_url', 'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'technologies' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
PHP,
            'app/Models/Skill.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = ['name', 'category', 'icon', 'proficiency', 'sort_order'];
}
PHP,
            'app/Models/Experience.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'company_name', 'role', 'location', 'start_date', 'end_date', 'is_current', 'description',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
        ];
    }
}
PHP,
            'app/Models/Education.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $fillable = [
        'institution', 'degree', 'field_of_study', 'start_date', 'end_date', 'description',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }
}
PHP,
            'app/Models/Certificate.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = ['title', 'issuer', 'issue_date', 'credential_url', 'description'];

    protected function casts(): array
    {
        return ['issue_date' => 'date'];
    }
}
PHP,
            'app/Models/SocialLink.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = ['platform', 'url', 'icon', 'sort_order'];
}
PHP,
            'app/Models/ContactMessage.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'status', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }
}
PHP,
            'app/Models/Setting.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name', 'site_tagline', 'contact_email', 'contact_phone', 'footer_text',
    ];
}
PHP,
        ];

        foreach ($models as $path => $content) {
            $this->writeFile($path, $content);
        }
    }

    private function writeSeeder(): void
    {
        $seeder = <<<'PHP'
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
PHP;
        $this->writeFile('database/seeders/PortfolioSeeder.php', $seeder);
    }
}