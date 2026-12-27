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