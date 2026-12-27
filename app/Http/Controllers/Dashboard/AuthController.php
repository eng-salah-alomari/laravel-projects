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