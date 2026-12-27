<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RepairPortfolio extends Command
{
protected $signature = 'app:repair-portfolio';
protected $description = 'Repair routes, admin auth controller, login view, and dashboard views';

public function handle(): int
{
    $files = [
        'routes/web.php' => <<<'PHP'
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
PHP,
        'app/Http/Controllers/Dashboard/AuthController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
public function showLoginForm(): View
{
    return view('dashboard.login');
}

public function login(Request $request): RedirectResponse
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard.index'))
            ->with('success', 'مرحباً بك في لوحة تحكم صلاح العمري.');
    }

    return back()
        ->withInput($request->only('email', 'remember'))
        ->withErrors(['email' => 'بيانات الدخول غير صحيحة.']);
}

public function logout(Request $request): RedirectResponse
{
    Auth::guard('admin')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('dashboard.login')
        ->with('success', 'تم تسجيل الخروج بنجاح.');
}
}
PHP,
        'resources/views/dashboard/login.blade.php' => <<<'BLADE'
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}" />
<title>تسجيل الدخول — صلاح العمري</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet" />
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: { fontFamily: { sans: ['Cairo', 'sans-serif'] }, colors: { navy: '#0B1F3A' } } } };
</script>
</head>
<body class="min-h-screen bg-gradient-to-br from-navy via-slate-900 to-sky-950 flex items-center justify-center p-4">
<div class="w-full max-w-md bg-white/95 backdrop-blur-xl rounded-3xl p-7 shadow-2xl border border-white/20 space-y-5">
<div>
  <span class="text-xs font-extrabold text-sky-800 bg-sky-100 px-3 py-1 rounded-full">صلاح العمري • CMS</span>
  <h1 class="text-xl font-extrabold text-navy mt-3">تسجيل دخول الإدارة</h1>
</div>

@include('dashboard.layouts.partials.alerts')

<form action="{{ route('dashboard.login.attempt') }}" method="POST" class="space-y-4">
  @csrf
  <div>
    <label class="block text-xs font-bold text-slate-700 mb-1">البريد الإلكتروني</label>
    <input type="email" name="email" value="{{ old('email', 'admin@salahalomari.dev') }}" required autofocus dir="ltr"
      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-navy focus:outline-none text-sm text-left" />
  </div>
  <div>
    <label class="block text-xs font-bold text-slate-700 mb-1">كلمة المرور</label>
    <input type="password" name="password" required dir="ltr"
      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-navy focus:outline-none text-sm text-left" />
  </div>
  <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600">
    <input type="checkbox" name="remember" class="rounded" />
    <span>تذكرني</span>
  </label>
  <button type="submit" class="w-full py-3 rounded-xl bg-navy hover:bg-slate-800 text-white text-sm font-extrabold">دخول</button>
</form>
</div>
</body>
</html>
BLADE,
    ];

    foreach ($files as $relativePath => $content) {
        $fullPath = base_path($relativePath);
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($fullPath, $content);
    }

    $this->info('REPAIR_OK');
    return self::SUCCESS;
}
}