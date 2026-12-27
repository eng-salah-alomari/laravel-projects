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