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