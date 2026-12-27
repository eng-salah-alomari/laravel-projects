<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SetupPortfolioBase extends Command
{
    protected $signature = 'app:setup-portfolio';
    protected $description = 'Configure .env, admin guard, and protected dashboard routes';

    public function handle(): int
    {
        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $env = file_get_contents($envPath);
            $replacements = [
                '/^APP_NAME=.*/m' => 'APP_NAME="صلاح العمري"',
                '/^APP_LOCALE=.*/m' => 'APP_LOCALE=ar',
                '/^APP_FALLBACK_LOCALE=.*/m' => 'APP_FALLBACK_LOCALE=ar',
                '/^DB_DATABASE=.*/m' => 'DB_DATABASE=salah_portfolio',
                '/^DB_USERNAME=.*/m' => 'DB_USERNAME=root',
                '/^DB_PASSWORD=.*/m' => 'DB_PASSWORD=',
            ];
            foreach ($replacements as $pattern => $value) {
                $env = preg_match($pattern, $env)
                    ? preg_replace($pattern, $value, $env)
                    : $env . PHP_EOL . $value;
            }
            file_put_contents($envPath, $env);
        }

        $authPath = config_path('auth.php');
        $auth = file_get_contents($authPath);
        if (!str_contains($auth, "'admin' => [")) {
            $auth = preg_replace(
                "/'guards'\s*=>\s*\[/",
                "'guards' => [\n        'admin' => ['driver' => 'session', 'provider' => 'admins'],",
                $auth,
                1
            );
            $auth = preg_replace(
                "/'providers'\s*=>\s*\[/",
                "'providers' => [\n        'admins' => ['driver' => 'eloquent', 'model' => App\\Models\\Admin::class],",
                $auth,
                1
            );
            file_put_contents($authPath, $auth);
        }

        $routes = <<<'PHP'
<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\Dashboard\AuthController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\CertificateController;
use App\Http\Controllers\Dashboard\ContactMessageController as DashboardContactMessageController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\EducationController;
use App\Http\Controllers\Dashboard\ExperienceController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\SkillsController;
use App\Http\Controllers\Dashboard\SocialLinkController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('index');
Route::post('/contact', ContactMessageController::class)->name('contact.store');

Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::resource('categories', CategoryController::class)->except(['show'])->names('categories');
        Route::resource('projects', ProjectController::class)->except(['show'])->names('projects');
        Route::resource('skills', SkillsController::class)->except(['show'])->names('skills');
        Route::resource('educations', EducationController::class)->only(['index', 'store', 'update', 'destroy'])->names('educations');
        Route::resource('experiences', ExperienceController::class)->only(['index', 'store', 'update', 'destroy'])->names('experiences');
        Route::resource('certificates', CertificateController::class)->only(['index', 'store', 'update', 'destroy'])->names('certificates');
        Route::resource('social-links', SocialLinkController::class)->only(['index', 'store', 'update', 'destroy'])->names('social-links');
        Route::resource('messages', DashboardContactMessageController::class)->only(['index', 'show', 'update', 'destroy'])->names('messages');

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
PHP;
        file_put_contents(base_path('routes/web.php'), $routes);

        $this->info('BASE_SETUP_OK');
        return self::SUCCESS;
    }
}