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