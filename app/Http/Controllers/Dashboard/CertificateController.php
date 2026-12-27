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