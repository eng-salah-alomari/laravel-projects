<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SetupPortfolioControllers extends Command
{
    protected $signature = 'app:setup-controllers';
    protected $description = 'Write public and dashboard controllers for Salah Al-Omari portfolio';

    public function handle(): int
    {
        $files = [
            'app/Http/Controllers/HomeController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('web.index', [
            'profile' => Profile::first(),
            'setting' => Setting::first(),
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(),
            'projects' => Project::with('category')->orderByDesc('is_featured')->orderBy('sort_order')->latest()->get(),
            'skills' => Skill::orderBy('sort_order')->orderByDesc('proficiency')->get(),
            'experiences' => Experience::orderByDesc('is_current')->orderByDesc('start_date')->get(),
            'educations' => Education::orderByDesc('start_date')->get(),
            'certificates' => Certificate::orderByDesc('issue_date')->get(),
            'socialLinks' => SocialLink::orderBy('sort_order')->get(),
        ]);
    }
}
PHP,
            'app/Http/Controllers/ContactMessageController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function __invoke(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:4000'],
        ]);

        $contactMessage = ContactMessage::create([
            ...$validated,
            'status' => 'new',
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'تم إرسال رسالتك بنجاح، سنتواصل معك قريباً.',
                'id' => $contactMessage->id,
            ], 201);
        }

        return back()->with('success', 'تم إرسال رسالتك بنجاح، سنتواصل معك قريباً.');
    }
}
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
            'app/Http/Controllers/Dashboard/DashboardController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $projectsCount = Project::count();
        $skillsCount = Skill::count();
        $experiencesCount = Experience::count();
        $educationsCount = Education::count();
        $certificatesCount = Certificate::count();
        $messagesCount = ContactMessage::count();
        $unreadMessagesCount = ContactMessage::where('status', 'new')->count();

        return view('dashboard.index', [
            'projectsCount' => $projectsCount,
            'skillsCount' => $skillsCount,
            'experiencesCount' => $experiencesCount,
            'educationsCount' => $educationsCount,
            'certificatesCount' => $certificatesCount,
            'careerTotal' => $experiencesCount + $educationsCount + $certificatesCount,
            'messagesCount' => $messagesCount,
            'unreadMessagesCount' => $unreadMessagesCount,
            'recentProjects' => Project::with('category')->latest()->take(5)->get(),
        ]);
    }
}
PHP,
            'app/Http/Controllers/Dashboard/ProfileController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $admin = Auth::guard('admin')->user();
        $profile = Profile::firstOrCreate([], [
            'full_name' => $admin?->name ?? 'صلاح العمري',
            'email' => $admin?->email,
            'is_available_for_hire' => true,
        ]);

        return view('dashboard.profile', [
            'user' => $admin,
            'profile' => $profile,
        ]);
    }

    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        $profile = Profile::firstOrCreate([], [
            'full_name' => $admin?->name ?? 'صلاح العمري',
            'email' => $admin?->email,
            'is_available_for_hire' => true,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'job_title' => ['nullable', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'location' => ['nullable', 'string', 'max:160'],
            'bio' => ['nullable', 'string', 'max:4000'],
            'is_available_for_hire' => ['nullable', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($profile->avatar && Storage::disk('public')->exists($profile->avatar)) {
                Storage::disk('public')->delete($profile->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('profiles/avatars', 'public');
        }

        if ($request->hasFile('cv_file')) {
            if ($profile->cv_file && Storage::disk('public')->exists($profile->cv_file)) {
                Storage::disk('public')->delete($profile->cv_file);
            }
            $validated['cv_file'] = $request->file('cv_file')->store('profiles/cv', 'public');
        }

        $profile->update([
            'full_name' => $validated['name'],
            'email' => $validated['email'],
            'job_title' => $validated['job_title'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'location' => $validated['location'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'is_available_for_hire' => $request->boolean('is_available_for_hire'),
            'avatar' => $validated['avatar'] ?? $profile->avatar,
            'cv_file' => $validated['cv_file'] ?? $profile->cv_file,
        ]);

        if ($admin) {
            $admin->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'تم تحديث بيانات الملف الشخصي بنجاح.',
                'profile' => [
                    'avatar_url' => $profile->avatar ? Storage::disk('public')->url($profile->avatar) : null,
                    'cv_url' => $profile->cv_file ? Storage::disk('public')->url($profile->cv_file) : null,
                ],
            ]);
        }

        return back()->with('success', 'تم تحديث بيانات الملف الشخصي بنجاح.');
    }
}
PHP,
            'app/Http/Controllers/Dashboard/CategoryController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $categories = Category::when($search !== '', function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        })->orderBy('sort_order')->orderByDesc('id')->paginate(10)->withQueryString();

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('dashboard.categories', compact('categories', 'search'))->render(),
            ]);
        }

        return view('dashboard.categories', compact('categories', 'search'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);
        if ($slug === '') {
            $slug = 'cat-' . Str::random(6);
        }

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return $this->respond($request, 'تمت إضافة التصنيف بنجاح.');
    }

    public function update(Request $request, Category $category): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'unique:categories,slug,' . $category->id],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?: $category->slug,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return $this->respond($request, 'تم تحديث التصنيف بنجاح.');
    }

    public function destroy(Request $request, Category $category): JsonResponse|RedirectResponse
    {
        $category->delete();

        return $this->respond($request, 'تم حذف التصنيف بنجاح.');
    }

    private function respond(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('dashboard.categories.index')->with('success', $message);
    }
}
PHP,
            'app/Http/Controllers/Dashboard/ProjectController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');

        $projects = Project::with('category')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%");
            })
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('dashboard.projects', compact('projects', 'categories', 'search', 'categoryId'))->render(),
            ]);
        }

        return view('dashboard.projects', compact('projects', 'categories', 'search', 'categoryId'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:160'],
            'summary' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:4000'],
            'technologies' => ['nullable', 'string', 'max:500'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'repo_url' => ['nullable', 'url', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('projects', 'public')
            : null;

        Project::create([
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'summary' => $validated['summary'] ?? null,
            'description' => $validated['description'] ?? null,
            'technologies' => $this->parseTechnologies($validated['technologies'] ?? ''),
            'image' => $imagePath,
            'demo_url' => $validated['demo_url'] ?? null,
            'repo_url' => $validated['repo_url'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return $this->respond($request, 'تمت إضافة المشروع بنجاح.');
    }

    public function update(Request $request, Project $project): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:160'],
            'summary' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:4000'],
            'technologies' => ['nullable', 'string', 'max:500'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'repo_url' => ['nullable', 'url', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $imagePath = $project->image;
        if ($request->hasFile('image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('projects', 'public');
        }

        $project->update([
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'summary' => $validated['summary'] ?? null,
            'description' => $validated['description'] ?? null,
            'technologies' => $this->parseTechnologies($validated['technologies'] ?? ''),
            'image' => $imagePath,
            'demo_url' => $validated['demo_url'] ?? null,
            'repo_url' => $validated['repo_url'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return $this->respond($request, 'تم تحديث المشروع بنجاح.');
    }

    public function destroy(Request $request, Project $project): JsonResponse|RedirectResponse
    {
        if ($project->image && Storage::disk('public')->exists($project->image)) {
            Storage::disk('public')->delete($project->image);
        }
        $project->delete();

        return $this->respond($request, 'تم حذف المشروع بنجاح.');
    }

    private function parseTechnologies(string $raw): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/[,،]/u', $raw) ?: [])));
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'project';
        $slug = $base;
        $i = 1;
        while (Project::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function respond(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('dashboard.projects.index')->with('success', $message);
    }
}
PHP,
            'app/Http/Controllers/Dashboard/SkillsController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillsController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $skills = Skill::when($search !== '', function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('icon', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%");
        })->orderBy('sort_order')->orderByDesc('id')->paginate(12)->withQueryString();

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('dashboard.skills', compact('skills', 'search'))->render(),
            ]);
        }

        return view('dashboard.skills', compact('skills', 'search'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:120'],
            'proficiency' => ['required', 'integer', 'min:0', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Skill::create($validated);

        return $this->respond($request, 'تمت إضافة المهارة بنجاح.');
    }

    public function update(Request $request, Skill $skill): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:120'],
            'proficiency' => ['required', 'integer', 'min:0', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $skill->update($validated);

        return $this->respond($request, 'تم تحديث المهارة بنجاح.');
    }

    public function destroy(Request $request, Skill $skill): JsonResponse|RedirectResponse
    {
        $skill->delete();

        return $this->respond($request, 'تم حذف المهارة بنجاح.');
    }

    private function respond(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('dashboard.skills.index')->with('success', $message);
    }
}
PHP,
            'app/Http/Controllers/Dashboard/ExperienceController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $experiences = Experience::when($search !== '', function ($q) use ($search) {
            $q->where('company_name', 'like', "%{$search}%")
                ->orWhere('role', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%");
        })->orderByDesc('is_current')->orderByDesc('start_date')->paginate(10)->withQueryString();

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('dashboard.experiences', compact('experiences', 'search'))->render(),
            ]);
        }

        return view('dashboard.experiences', compact('experiences', 'search'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'role' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2500'],
        ]);

        $isCurrent = $request->boolean('is_current');
        Experience::create([
            ...$validated,
            'is_current' => $isCurrent,
            'end_date' => $isCurrent ? null : ($validated['end_date'] ?? null),
        ]);

        return $this->respond($request, 'تمت إضافة الخبرة العملية بنجاح.');
    }

    public function update(Request $request, Experience $experience): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'role' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2500'],
        ]);

        $isCurrent = $request->boolean('is_current');
        $experience->update([
            ...$validated,
            'is_current' => $isCurrent,
            'end_date' => $isCurrent ? null : ($validated['end_date'] ?? null),
        ]);

        return $this->respond($request, 'تم تحديث الخبرة العملية بنجاح.');
    }

    public function destroy(Request $request, Experience $experience): JsonResponse|RedirectResponse
    {
        $experience->delete();

        return $this->respond($request, 'تم حذف الخبرة العملية بنجاح.');
    }

    private function respond(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('dashboard.experiences.index')->with('success', $message);
    }
}
PHP,
            'app/Http/Controllers/Dashboard/EducationController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $educations = Education::when($search !== '', function ($q) use ($search) {
            $q->where('institution', 'like', "%{$search}%")
                ->orWhere('degree', 'like', "%{$search}%")
                ->orWhere('field_of_study', 'like', "%{$search}%");
        })->orderByDesc('start_date')->paginate(10)->withQueryString();

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('dashboard.educations', compact('educations', 'search'))->render(),
            ]);
        }

        return view('dashboard.educations', compact('educations', 'search'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'institution' => ['required', 'string', 'max:180'],
            'degree' => ['required', 'string', 'max:180'],
            'field_of_study' => ['nullable', 'string', 'max:180'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:2500'],
        ]);

        Education::create($validated);

        return $this->respond($request, 'تمت إضافة المؤهل الأكاديمي بنجاح.');
    }

    public function update(Request $request, Education $education): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'institution' => ['required', 'string', 'max:180'],
            'degree' => ['required', 'string', 'max:180'],
            'field_of_study' => ['nullable', 'string', 'max:180'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:2500'],
        ]);

        $education->update($validated);

        return $this->respond($request, 'تم تحديث المؤهل الأكاديمي بنجاح.');
    }

    public function destroy(Request $request, Education $education): JsonResponse|RedirectResponse
    {
        $education->delete();

        return $this->respond($request, 'تم حذف المؤهل الأكاديمي بنجاح.');
    }

    private function respond(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('dashboard.educations.index')->with('success', $message);
    }
}
PHP,
            'app/Http/Controllers/Dashboard/CertificateController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $certificates = Certificate::when($search !== '', function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('issuer', 'like', "%{$search}%");
        })->orderByDesc('issue_date')->paginate(10)->withQueryString();

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('dashboard.certificates', compact('certificates', 'search'))->render(),
            ]);
        }

        return view('dashboard.certificates', compact('certificates', 'search'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'issuer' => ['required', 'string', 'max:180'],
            'issue_date' => ['nullable', 'date'],
            'credential_url' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        Certificate::create($validated);

        return $this->respond($request, 'تمت إضافة الشهادة بنجاح.');
    }

    public function update(Request $request, Certificate $certificate): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'issuer' => ['required', 'string', 'max:180'],
            'issue_date' => ['nullable', 'date'],
            'credential_url' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $certificate->update($validated);

        return $this->respond($request, 'تم تحديث الشهادة بنجاح.');
    }

    public function destroy(Request $request, Certificate $certificate): JsonResponse|RedirectResponse
    {
        $certificate->delete();

        return $this->respond($request, 'تم حذف الشهادة بنجاح.');
    }

    private function respond(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('dashboard.certificates.index')->with('success', $message);
    }
}
PHP,
            'app/Http/Controllers/Dashboard/SocialLinkController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $socialLinks = SocialLink::when($search !== '', function ($q) use ($search) {
            $q->where('platform', 'like', "%{$search}%")
                ->orWhere('url', 'like', "%{$search}%")
                ->orWhere('icon', 'like', "%{$search}%");
        })->orderBy('sort_order')->orderByDesc('id')->paginate(10)->withQueryString();

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('dashboard.social-links', compact('socialLinks', 'search'))->render(),
            ]);
        }

        return view('dashboard.social-links', compact('socialLinks', 'search'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:50'],
            'url' => ['required', 'url', 'max:255'],
            'icon' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        SocialLink::create([
            ...$validated,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return $this->respond($request, 'تمت إضافة رابط التواصل بنجاح.');
    }

    public function update(Request $request, SocialLink $socialLink): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:50'],
            'url' => ['required', 'url', 'max:255'],
            'icon' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $socialLink->update([
            ...$validated,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return $this->respond($request, 'تم تحديث رابط التواصل بنجاح.');
    }

    public function destroy(Request $request, SocialLink $socialLink): JsonResponse|RedirectResponse
    {
        $socialLink->delete();

        return $this->respond($request, 'تم حذف رابط التواصل بنجاح.');
    }

    private function respond(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message]);
        }

        return redirect()->route('dashboard.social-links.index')->with('success', $message);
    }
}
PHP,
            'app/Http/Controllers/Dashboard/ContactMessageController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $messages = ContactMessage::when($search !== '', function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('subject', 'like', "%{$search}%");
        })->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $unreadCount = ContactMessage::where('status', 'new')->count();

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('dashboard.messages', compact('messages', 'search', 'status', 'unreadCount'))->render(),
                'unread_count' => $unreadCount,
            ]);
        }

        return view('dashboard.messages', compact('messages', 'search', 'status', 'unreadCount'));
    }

    public function show(ContactMessage $message): JsonResponse
    {
        if ($message->status === 'new') {
            $message->update([
                'status' => 'read',
                'read_at' => now(),
            ]);
        }

        return response()->json([
            'data' => $message->fresh(),
            'unread_count' => ContactMessage::where('status', 'new')->count(),
        ]);
    }

    public function update(Request $request, ContactMessage $message): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,read,in_progress,replied,archived'],
        ]);

        $message->update([
            'status' => $validated['status'],
            'read_at' => $validated['status'] !== 'new' ? ($message->read_at ?? now()) : null,
        ]);

        $unreadCount = ContactMessage::where('status', 'new')->count();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'تم تحديث حالة الرسالة.',
                'unread_count' => $unreadCount,
            ]);
        }

        return back()->with('success', 'تم تحديث حالة الرسالة.');
    }

    public function destroy(Request $request, ContactMessage $message): JsonResponse|RedirectResponse
    {
        $message->delete();
        $unreadCount = ContactMessage::where('status', 'new')->count();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'تم حذف الرسالة بنجاح.',
                'unread_count' => $unreadCount,
            ]);
        }

        return back()->with('success', 'تم حذف الرسالة بنجاح.');
    }
}
PHP,
            'app/Http/Controllers/Dashboard/SettingController.php' => <<<'PHP'
<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $setting = Setting::firstOrCreate([], [
            'site_name' => 'صلاح العمري',
            'site_tagline' => 'بورتفوليو ولوحة إدارة محتوى متكاملة',
        ]);

        return view('dashboard.settings', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:150'],
            'site_tagline' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'footer_text' => ['nullable', 'string', 'max:255'],
        ]);

        $setting = Setting::firstOrCreate([]);
        $setting->update($validated);

        return back()->with('success', 'تم حفظ إعدادات الموقع بنجاح.');
    }
}
PHP,
        ];

        foreach ($files as $relativePath => $content) {
            $fullPath = base_path($relativePath);
            $dir = dirname($fullPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            file_put_contents($fullPath, $content);
        }

        $this->info('CONTROLLERS_OK');
        return self::SUCCESS;
    }
}