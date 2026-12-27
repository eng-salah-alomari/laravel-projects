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