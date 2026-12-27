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