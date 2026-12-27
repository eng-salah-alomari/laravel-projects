<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SetupPortfolioViews extends Command
{
    protected $signature = 'app:setup-views';
    protected $description = 'Write public and dashboard Blade views with Salah Al-Omari Navy/White Glassmorphism theme';

    public function handle(): int
    {
        $views = [
            'resources/views/dashboard/layouts/partials/alerts.blade.php' => <<<'BLADE'
@if (session('success'))
  <div class="rounded-2xl px-4 py-3 text-xs sm:text-sm font-bold bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-300">
    {{ session('success') }}
  </div>
@endif

@if (session('error'))
  <div class="rounded-2xl px-4 py-3 text-xs sm:text-sm font-bold bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-300">
    {{ session('error') }}
  </div>
@endif

@if ($errors->any())
  <div class="rounded-2xl px-4 py-3 text-xs sm:text-sm font-bold bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-300">
    <ul class="list-disc list-inside space-y-1">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
BLADE,
            'resources/views/dashboard/layouts/partials/add-modal.blade.php' => <<<'BLADE'
<div id="addModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 backdrop-blur-sm p-4">
  <div id="addModalCard" class="w-full max-w-xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-2xl p-6 space-y-4 transition-all duration-200 scale-95 opacity-0">
    <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-slate-800 pb-3">
      <div>
        <span id="addModalTableTag" class="inline-block text-[11px] font-mono px-2.5 py-0.5 rounded-full bg-sky-900/10 text-sky-900 dark:text-sky-300 font-bold mb-1">dashboard</span>
        <h3 id="addModalTitle" class="text-base font-extrabold text-slate-900 dark:text-white">إضافة عنصر</h3>
      </div>
      <button id="closeAddModalBtn" type="button" class="p-2 rounded-xl text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">✕</button>
    </div>

    <form id="modalAddForm" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf
      <input id="modalFormMethod" type="hidden" name="_method" value="PUT" disabled />
      <div id="modalDynamicFields" class="space-y-3.5"></div>
      <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200/80 dark:border-slate-800">
        <button id="cancelAddModalBtn" type="button" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold">إلغاء</button>
        <button id="modalSubmitBtn" type="submit" class="px-5 py-2.5 rounded-xl bg-sky-900 hover:bg-sky-800 text-white text-xs font-extrabold shadow-lg transition-all">حفظ</button>
      </div>
    </form>
  </div>
</div>
BLADE,
            'resources/views/dashboard/layouts/partials/confirm-delete-modal.blade.php' => <<<'BLADE'
<div id="deleteConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 backdrop-blur-sm p-4">
  <div id="deleteConfirmCard" class="w-full max-w-md bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-2xl p-6 space-y-4 transition-all duration-200 scale-95 opacity-0">
    <div class="flex items-center justify-between">
      <h3 class="text-base font-extrabold text-rose-600 dark:text-rose-400">تأكيد الحذف</h3>
      <button id="closeDeleteConfirmBtn" type="button" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">✕</button>
    </div>
    <p id="deleteConfirmMessage" class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
      هل أنت متأكد من حذف هذا العنصر؟
    </p>
    <div class="flex items-center justify-end gap-2 pt-2">
      <button id="cancelDeleteConfirmBtn" type="button" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold">إلغاء</button>
      <button id="confirmDeleteActionBtn" type="button" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold">نعم، احذف</button>
    </div>
  </div>
</div>
BLADE,
            'resources/views/dashboard/layouts/app.blade.php' => <<<'BLADE'
<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'لوحة التحكم') — صلاح العمري</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: { sans: ['Cairo', 'sans-serif'] },
          colors: { navy: { DEFAULT: '#0B1F3A', 800: '#102A4E', 900: '#071426' } }
        }
      }
    };
  </script>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-navy-900 dark:text-slate-100 min-h-screen flex">
  <div id="toastContainer" class="fixed top-5 left-5 z-[100] flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

  @php
    $unreadBadge = \App\Models\ContactMessage::where('status', 'new')->count();
    $navItems = [
      ['route' => 'dashboard.index', 'label' => 'لوحة المعلومات', 'badge' => null],
      ['route' => 'dashboard.profile.edit', 'label' => 'الملف الشخصي', 'badge' => null],
      ['route' => 'dashboard.categories.index', 'label' => 'التصنيفات', 'badge' => null],
      ['route' => 'dashboard.projects.index', 'label' => 'المشاريع', 'badge' => null],
      ['route' => 'dashboard.skills.index', 'label' => 'المهارات', 'badge' => null],
      ['route' => 'dashboard.experiences.index', 'label' => 'الخبرات العملية', 'badge' => null],
      ['route' => 'dashboard.educations.index', 'label' => 'التعليم الأكاديمي', 'badge' => null],
      ['route' => 'dashboard.certificates.index', 'label' => 'الشهادات', 'badge' => null],
      ['route' => 'dashboard.social-links.index', 'label' => 'روابط التواصل', 'badge' => null],
      ['route' => 'dashboard.messages.index', 'label' => 'رسائل التواصل', 'badge' => $unreadBadge],
      ['route' => 'dashboard.settings.edit', 'label' => 'إعدادات الموقع', 'badge' => null],
    ];
  @endphp

  <aside class="w-64 shrink-0 bg-navy text-white border-l border-white/10 hidden lg:flex flex-col justify-between p-5">
    <div class="space-y-6">
      <div class="flex items-center gap-3 pb-4 border-b border-white/10">
        <div class="w-10 h-10 rounded-2xl bg-white/15 backdrop-blur flex items-center justify-center font-extrabold">ص</div>
        <div>
          <div class="text-sm font-extrabold">صلاح العمري</div>
          <div class="text-[11px] text-sky-200">CMS Dashboard</div>
        </div>
      </div>

      <nav class="space-y-1">
        @foreach ($navItems as $item)
          @php $active = request()->routeIs($item['route'] . '*') || request()->routeIs($item['route']); @endphp
          <a href="{{ route($item['route']) }}"
            class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ $active ? 'bg-white text-navy shadow' : 'text-slate-200 hover:bg-white/10' }}">
            <span>{{ $item['label'] }}</span>
            @if (!is_null($item['badge']))
              <span id="badgeUnreadMessages" class="px-2 py-0.5 rounded-full text-[10px] {{ $active ? 'bg-navy text-white' : 'bg-sky-400/20 text-sky-200' }}">
                {{ $item['badge'] }}
              </span>
            @endif
          </a>
        @endforeach
      </nav>
    </div>

    <div class="space-y-2 pt-4 border-t border-white/10">
      <a href="{{ route('index') }}" target="_blank" class="block text-center py-2 rounded-xl bg-white/10 hover:bg-white/15 text-xs font-bold">عرض الموقع</a>
      <form action="{{ route('dashboard.logout') }}" method="POST">
        @csrf
        <button type="submit" class="w-full py-2 rounded-xl bg-rose-600/90 hover:bg-rose-600 text-xs font-extrabold">تسجيل الخروج</button>
      </form>
    </div>
  </aside>

  <div class="flex-1 flex flex-col min-w-0">
    <header class="sticky top-0 z-30 bg-white/80 dark:bg-navy-800/80 backdrop-blur-md border-b border-slate-200/80 dark:border-white/10 px-5 py-4 flex items-center justify-between gap-4">
      <div>
        <h1 class="text-base sm:text-lg font-extrabold text-navy dark:text-white">@yield('page_title')</h1>
        <p class="text-xs text-slate-500 dark:text-slate-300">@yield('page_subtitle')</p>
      </div>
      <button id="themeToggleBtn" type="button" class="px-3.5 py-2 rounded-xl border border-slate-200 dark:border-white/15 text-xs font-bold">
        تبديل الثيم
      </button>
    </header>

    <main class="flex-1 p-5 sm:p-6">
      @yield('content')
    </main>
  </div>

  <script>
    window.showToast = function (message, type = 'success') {
      const container = document.getElementById('toastContainer');
      if (!container) return;
      const toast = document.createElement('div');
      const color = type === 'error' ? 'border-rose-500' : 'border-sky-400';
      toast.className = `pointer-events-auto flex items-center gap-2.5 bg-navy text-white border ${color} px-4 py-3 rounded-2xl shadow-xl text-xs font-bold`;
      const dot = document.createElement('span');
      dot.className = `w-2.5 h-2.5 rounded-full ${type === 'error' ? 'bg-rose-500' : 'bg-emerald-400'}`;
      const span = document.createElement('span');
      span.textContent = message;
      toast.append(dot, span);
      container.appendChild(toast);
      setTimeout(() => toast.remove(), 3200);
    };

    document.addEventListener('DOMContentLoaded', () => {
      const saved = localStorage.getItem('salah_theme') || 'light';
      document.documentElement.classList.toggle('dark', saved === 'dark');
      document.getElementById('themeToggleBtn')?.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('salah_theme', isDark ? 'dark' : 'light');
      });
    });
  </script>
  @stack('scripts')
</body>
</html>
BLADE,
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
        <input type="email" name="email" value="{{ old('email') }}" required autofocus dir="ltr"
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
            'resources/views/dashboard/index.blade.php' => <<<'BLADE'
@extends('dashboard.layouts.app')
@section('title', 'لوحة المعلومات')
@section('page_title', 'لوحة المعلومات')
@section('page_subtitle', 'إحصائيات حية لبورتفوليو صلاح العمري')

@section('content')
  <div class="space-y-6">
    @include('dashboard.layouts.partials.alerts')

    <div class="rounded-3xl bg-gradient-to-l from-navy via-slate-900 to-sky-900 text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xl">
      <div>
        <p class="text-xs text-sky-200 font-bold">مرحباً بك</p>
        <h2 class="text-2xl font-extrabold mt-1">صلاح العمري</h2>
        <p class="text-sm text-slate-200 mt-1">إدارة المشاريع، المهارات، الخبرات، التعليم، الشهادات، والرسائل.</p>
      </div>
      <a href="{{ route('dashboard.projects.index') }}" class="px-5 py-2.5 rounded-xl bg-white text-navy text-xs font-extrabold shrink-0">إدارة المشاريع</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <div class="bg-white dark:bg-slate-900/80 backdrop-blur rounded-2xl p-5 border border-slate-200/80 dark:border-white/10">
        <div class="text-xs font-bold text-slate-500">المشاريع</div>
        <div class="text-2xl font-extrabold text-navy dark:text-white mt-1">{{ $projectsCount }}</div>
      </div>
      <div class="bg-white dark:bg-slate-900/80 backdrop-blur rounded-2xl p-5 border border-slate-200/80 dark:border-white/10">
        <div class="text-xs font-bold text-slate-500">المهارات</div>
        <div class="text-2xl font-extrabold text-navy dark:text-white mt-1">{{ $skillsCount }}</div>
      </div>
      <div class="bg-white dark:bg-slate-900/80 backdrop-blur rounded-2xl p-5 border border-slate-200/80 dark:border-white/10">
        <div class="text-xs font-bold text-slate-500">الخبرات والتعليم والشهادات</div>
        <div class="text-2xl font-extrabold text-navy dark:text-white mt-1">{{ $careerTotal }}</div>
      </div>
      <div class="bg-white dark:bg-slate-900/80 backdrop-blur rounded-2xl p-5 border border-slate-200/80 dark:border-white/10">
        <div class="text-xs font-bold text-slate-500">الرسائل (غير مقروءة: {{ $unreadMessagesCount }})</div>
        <div class="text-2xl font-extrabold text-navy dark:text-white mt-1">{{ $messagesCount }}</div>
      </div>
    </div>

    <div class="bg-white dark:bg-slate-900/80 rounded-2xl p-6 border border-slate-200/80 dark:border-white/10 space-y-3">
      <h3 class="text-sm font-extrabold text-navy dark:text-white">أحدث المشاريع</h3>
      @forelse ($recentProjects as $project)
        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-white/5">
          <div>
            <div class="text-sm font-bold">{{ $project->title }}</div>
            <div class="text-xs text-slate-500">{{ $project->category?->name ?? 'بدون تصنيف' }}</div>
          </div>
          <span class="text-xs font-mono text-slate-400" dir="ltr">{{ optional($project->created_at)->format('Y-m-d') }}</span>
        </div>
      @empty
        <p class="text-xs text-slate-500">لا توجد مشاريع بعد.</p>
      @endforelse
    </div>
  </div>
@endsection
BLADE,
            'resources/views/dashboard/settings.blade.php' => <<<'BLADE'
@extends('dashboard.layouts.app')
@section('title', 'إعدادات الموقع')
@section('page_title', 'إعدادات الموقع')
@section('page_subtitle', 'تعديل الهوية العامة ومعلومات التواصل')

@section('content')
  <div class="max-w-3xl space-y-5">
    @include('dashboard.layouts.partials.alerts')
    <form action="{{ route('dashboard.settings.update') }}" method="POST" class="bg-white dark:bg-slate-900/80 rounded-2xl p-6 border border-slate-200/80 dark:border-white/10 space-y-4">
      @csrf
      @method('PUT')
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold mb-1">اسم الموقع</label>
          <input type="text" name="site_name" value="{{ old('site_name', $setting->site_name) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold mb-1">الشعار الوصفي</label>
          <input type="text" name="site_tagline" value="{{ old('site_tagline', $setting->site_tagline) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-bold mb-1">البريد الإلكتروني</label>
          <input type="email" name="contact_email" value="{{ old('contact_email', $setting->contact_email) }}" dir="ltr" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm text-left" />
        </div>
        <div>
          <label class="block text-xs font-bold mb-1">رقم الهاتف</label>
          <input type="text" name="contact_phone" value="{{ old('contact_phone', $setting->contact_phone) }}" dir="ltr" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm text-left" />
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold mb-1">نص التذييل</label>
        <input type="text" name="footer_text" value="{{ old('footer_text', $setting->footer_text) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm" />
      </div>
      <button type="submit" class="px-5 py-2.5 rounded-xl bg-navy text-white text-xs font-extrabold">حفظ الإعدادات</button>
    </form>
  </div>
@endsection
BLADE,
            'resources/views/dashboard/projects.blade.php' => <<<'BLADE'
@extends('dashboard.layouts.app')
@section('title', 'إدارة المشاريع')
@section('page_title', 'إدارة المشاريع')
@section('page_subtitle', 'إضافة وتعديل وحذف والبحث في مشاريع صلاح العمري')

@section('content')
  <div id="projectsContainer" class="space-y-5">
    @include('dashboard.layouts.partials.alerts')
    <div class="bg-white dark:bg-slate-900/80 rounded-2xl p-5 border border-slate-200/80 dark:border-white/10 flex flex-wrap items-center justify-between gap-3">
      <button id="addProjectBtn" type="button" class="px-4 py-2.5 rounded-xl bg-navy text-white text-xs font-extrabold">+ إضافة مشروع</button>
      <form id="projectFilterForm" action="{{ route('dashboard.projects.index') }}" method="GET" class="flex flex-wrap gap-2">
        <select name="category_id" class="px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs font-bold">
          <option value="">كل التصنيفات</option>
          @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected((string)$categoryId === (string)$cat->id)>{{ $cat->name }}</option>
          @endforeach
        </select>
        <input id="projectSearchInput" type="text" name="search" value="{{ $search }}" placeholder="بحث..." class="px-4 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs" />
        <button type="submit" class="px-4 py-2 rounded-xl bg-sky-900 text-white text-xs font-bold">بحث</button>
      </form>
    </div>

    <div class="bg-white dark:bg-slate-900/80 rounded-2xl border border-slate-200/80 dark:border-white/10 overflow-x-auto">
      <table class="w-full text-right text-xs sm:text-sm">
        <thead class="bg-slate-50 dark:bg-white/5 text-xs font-extrabold">
          <tr>
            <th class="p-3.5">#</th>
            <th class="p-3.5">المشروع</th>
            <th class="p-3.5">التصنيف</th>
            <th class="p-3.5">التقنيات</th>
            <th class="p-3.5 text-center">الإجراءات</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/70 dark:divide-white/10">
          @forelse ($projects as $project)
            <tr>
              <td class="p-3.5">{{ $project->id }}</td>
              <td class="p-3.5 font-extrabold">{{ $project->title }}</td>
              <td class="p-3.5">{{ $project->category?->name ?? '—' }}</td>
              <td class="p-3.5 text-xs">{{ implode(', ', $project->technologies ?? []) }}</td>
              <td class="p-3.5 text-center space-x-2 space-x-reverse">
                <button type="button" class="edit-project-btn px-3 py-1.5 rounded-lg border text-xs font-bold"
                  data-title="{{ $project->title }}"
                  data-category-id="{{ $project->category_id }}"
                  data-summary="{{ $project->summary }}"
                  data-description="{{ $project->description }}"
                  data-technologies="{{ implode(', ', $project->technologies ?? []) }}"
                  data-demo-url="{{ $project->demo_url }}"
                  data-repo-url="{{ $project->repo_url }}"
                  data-is-featured="{{ $project->is_featured ? '1' : '0' }}"
                  data-sort-order="{{ $project->sort_order }}"
                  data-update-url="{{ route('dashboard.projects.update', $project) }}">تعديل</button>
                <form class="delete-project-form inline" data-title="{{ $project->title }}" action="{{ route('dashboard.projects.destroy', $project) }}" method="POST">
                  @csrf @method('DELETE')
                  <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600/10 text-rose-600 text-xs font-bold">حذف</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="p-8 text-center text-slate-500">لا توجد مشاريع.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @include('dashboard.layouts.partials.add-modal')
  @include('dashboard.layouts.partials.confirm-delete-modal')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const categories = @json($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name]));
  const storeUrl = @json(route('dashboard.projects.store'));
  const indexUrl = @json(route('dashboard.projects.index'));
  const modal = document.getElementById('addModal');
  const card = document.getElementById('addModalCard');
  const form = document.getElementById('modalAddForm');
  const methodEl = document.getElementById('modalFormMethod');
  const fields = document.getElementById('modalDynamicFields');
  let pendingDelete = null;

  const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';

  const renderFields = (v = {}) => {
    const opts = ['<option value="">بدون تصنيف</option>'].concat(
      categories.map(c => `<option value="${c.id}" ${String(v.category_id||'')===String(c.id)?'selected':''}>${c.name}</option>`)
    ).join('');
    fields.innerHTML = `
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <input name="title" type="text" required placeholder="عنوان المشروع" value="${v.title||''}" class="px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm" />
        <select name="category_id" class="px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm">${opts}</select>
      </div>
      <input name="summary" type="text" placeholder="ملخص قصير" value="${v.summary||''}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm" />
      <input name="technologies" type="text" placeholder="Laravel, MySQL, Flutter" value="${v.technologies||''}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm" />
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <input name="demo_url" type="url" placeholder="رابط المعاينة" value="${v.demo_url||''}" class="px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm" />
        <input name="repo_url" type="url" placeholder="رابط المستودع" value="${v.repo_url||''}" class="px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm" />
      </div>
      <input name="image" type="file" accept="image/*" class="w-full text-xs" />
      <textarea name="description" rows="3" placeholder="الوصف التفصيلي" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border text-sm">${v.description||''}</textarea>
    `;
  };

  const openModal = (isEdit, btn = null) => {
    document.getElementById('addModalTitle').textContent = isEdit ? 'تعديل مشروع' : 'إضافة مشروع';
    form.action = isEdit ? btn.dataset.updateUrl : storeUrl;
    methodEl.disabled = !isEdit;
    methodEl.value = 'PUT';
    renderFields(isEdit ? btn.dataset : {});
    modal.classList.remove('hidden'); modal.classList.add('flex');
    requestAnimationFrame(() => card.classList.remove('scale-95','opacity-0'));
  };

  const closeModal = () => {
    card.classList.add('scale-95','opacity-0');
    setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 160);
  };

  document.getElementById('addProjectBtn')?.addEventListener('click', () => openModal(false));
  document.getElementById('closeAddModalBtn')?.addEventListener('click', closeModal);
  document.getElementById('cancelAddModalBtn')?.addEventListener('click', closeModal);

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.edit-project-btn');
    if (btn) openModal(true, btn);
  });

  const refresh = async () => {
    const url = new URL(indexUrl, location.origin);
    url.searchParams.set('partial', '1');
    const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
    const data = await res.json().catch(() => ({}));
    if (!data.html) return location.reload();
    const doc = new DOMParser().parseFromString(data.html, 'text/html');
    document.getElementById('projectsContainer').innerHTML = doc.getElementById('projectsContainer').innerHTML;
  };

  form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const res = await fetch(form.action, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json' },
      body: new FormData(form),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) return window.showToast(data.message || 'تعذر الحفظ', 'error');
    closeModal();
    window.showToast(data.message || 'تم الحفظ', 'success');
    await refresh();
  });

  const delModal = document.getElementById('deleteConfirmModal');
  const delCard = document.getElementById('deleteConfirmCard');
  document.addEventListener('submit', (e) => {
    const f = e.target.closest('.delete-project-form');
    if (!f) return;
    e.preventDefault();
    pendingDelete = f;
    document.getElementById('deleteConfirmMessage').textContent = `حذف المشروع «${f.dataset.title}»؟`;
    delModal.classList.remove('hidden'); delModal.classList.add('flex');
    requestAnimationFrame(() => delCard.classList.remove('scale-95','opacity-0'));
  });

  const closeDel = () => {
    pendingDelete = null;
    delCard.classList.add('scale-95','opacity-0');
    setTimeout(() => { delModal.classList.add('hidden'); delModal.classList.remove('flex'); }, 160);
  };
  document.getElementById('cancelDeleteConfirmBtn')?.addEventListener('click', closeDel);
  document.getElementById('closeDeleteConfirmBtn')?.addEventListener('click', closeDel);
  document.getElementById('confirmDeleteActionBtn')?.addEventListener('click', async () => {
    if (!pendingDelete) return;
    const f = pendingDelete;
    closeDel();
    const res = await fetch(f.action, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json' },
      body: new FormData(f),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) return window.showToast(data.message || 'تعذر الحذف', 'error');
    window.showToast(data.message || 'تم الحذف', 'success');
    await refresh();
  });
});
</script>
@endpush
BLADE,
            'resources/views/web/index.blade.php' => <<<'BLADE'
<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>{{ $setting?->site_name ?? 'صلاح العمري' }} — بورتفوليو</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { fontFamily: { sans: ['Cairo', 'sans-serif'] }, colors: { navy: '#0B1F3A' } } } };
  </script>
</head>
<body class="bg-slate-50 text-slate-900">
  <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-slate-200/70">
    <div class="max-w-6xl mx-auto px-5 h-16 flex items-center justify-between">
      <a href="#top" class="font-extrabold text-navy text-lg">{{ $setting?->site_name ?? 'صلاح العمري' }}</a>
      <nav class="hidden md:flex items-center gap-6 text-sm font-bold text-slate-600">
        <a href="#projects" class="hover:text-navy">المشاريع</a>
        <a href="#skills" class="hover:text-navy">المهارات</a>
        <a href="#career" class="hover:text-navy">المسيرة</a>
        <a href="#contact" class="hover:text-navy">تواصل</a>
      </nav>
      <a href="{{ route('dashboard.index') }}" class="px-4 py-2 rounded-xl bg-navy text-white text-xs font-extrabold">لوحة التحكم</a>
    </div>
  </header>

  <main id="top" class="max-w-6xl mx-auto px-5 py-12 space-y-16">
    <section class="rounded-3xl bg-gradient-to-br from-navy via-slate-900 to-sky-900 text-white p-8 sm:p-12 shadow-2xl space-y-5">
      <span class="inline-block px-3.5 py-1 rounded-full bg-white/15 backdrop-blur text-xs font-bold">
        {{ $profile?->is_available_for_hire ? 'متاح للمشاريع الجديدة' : 'بورتفوليو رسمي' }}
      </span>
      <h1 class="text-3xl sm:text-4xl font-extrabold">{{ $profile?->full_name ?? 'صلاح العمري' }}</h1>
      <p class="text-sky-200 font-bold">{{ $profile?->job_title ?? 'مطور ويب وتطبيقات' }}</p>
      <p class="text-slate-200 max-w-2xl leading-relaxed">{{ $profile?->bio }}</p>
      <div class="flex flex-wrap gap-3 pt-2">
        @if ($profile?->cv_file)
          <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->cv_file) }}" target="_blank" class="px-5 py-2.5 rounded-xl bg-white text-navy text-xs font-extrabold">تحميل CV</a>
        @endif
        <a href="#contact" class="px-5 py-2.5 rounded-xl bg-white/15 border border-white/25 text-white text-xs font-extrabold">راسلني</a>
      </div>
    </section>

    <section id="projects" class="space-y-6">
      <h2 class="text-2xl font-extrabold text-navy">المشاريع</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($projects as $project)
          <article class="bg-white/90 backdrop-blur rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-3">
            <span class="text-xs font-bold text-sky-900 bg-sky-100 px-3 py-1 rounded-full">{{ $project->category?->name ?? 'مشروع' }}</span>
            <h3 class="text-lg font-extrabold text-navy">{{ $project->title }}</h3>
            <p class="text-sm text-slate-600">{{ $project->summary ?? $project->description }}</p>
            <div class="flex flex-wrap gap-1.5 pt-2">
              @foreach ($project->technologies ?? [] as $tech)
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-700">{{ $tech }}</span>
              @endforeach
            </div>
          </article>
        @empty
          <p class="text-sm text-slate-500">لا توجد مشاريع منشورة حالياً.</p>
        @endforelse
      </div>
    </section>

    <section id="skills" class="space-y-5">
      <h2 class="text-2xl font-extrabold text-navy">المهارات</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($skills as $skill)
          <div class="bg-white rounded-2xl p-4 border border-slate-200/80 space-y-2">
            <div class="flex justify-between text-sm font-extrabold"><span>{{ $skill->name }}</span><span>{{ $skill->proficiency }}%</span></div>
            <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-navy" style="width: {{ $skill->proficiency }}%"></div></div>
          </div>
        @endforeach
      </div>
    </section>

    <section id="career" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="bg-white rounded-2xl p-6 border border-slate-200/80 space-y-3">
        <h3 class="font-extrabold text-navy">الخبرات العملية</h3>
        @foreach ($experiences as $exp)
          <div class="border-b border-slate-100 pb-3 last:border-none">
            <div class="font-bold text-sm">{{ $exp->role }}</div>
            <div class="text-xs text-slate-500">{{ $exp->company_name }}</div>
          </div>
        @endforeach
      </div>
      <div class="bg-white rounded-2xl p-6 border border-slate-200/80 space-y-3">
        <h3 class="font-extrabold text-navy">التعليم الأكاديمي</h3>
        @foreach ($educations as $edu)
          <div class="border-b border-slate-100 pb-3 last:border-none">
            <div class="font-bold text-sm">{{ $edu->degree }}</div>
            <div class="text-xs text-slate-500">{{ $edu->institution }}</div>
          </div>
        @endforeach
      </div>
      <div class="bg-white rounded-2xl p-6 border border-slate-200/80 space-y-3">
        <h3 class="font-extrabold text-navy">الشهادات</h3>
        @foreach ($certificates as $cert)
          <div class="border-b border-slate-100 pb-3 last:border-none">
            <div class="font-bold text-sm">{{ $cert->title }}</div>
            <div class="text-xs text-slate-500">{{ $cert->issuer }}</div>
          </div>
        @endforeach
      </div>
    </section>

    <section id="contact" class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm max-w-3xl mx-auto space-y-4">
      <h2 class="text-2xl font-extrabold text-navy">تواصل معي</h2>
      @include('dashboard.layouts.partials.alerts')
      <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <input name="name" type="text" required placeholder="الاسم الكامل" class="px-4 py-2.5 rounded-xl bg-slate-50 border text-sm" />
          <input name="email" type="email" required placeholder="البريد الإلكتروني" class="px-4 py-2.5 rounded-xl bg-slate-50 border text-sm" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <input name="phone" type="text" placeholder="رقم الهاتف (اختياري)" class="px-4 py-2.5 rounded-xl bg-slate-50 border text-sm" />
          <input name="subject" type="text" required placeholder="الموضوع" class="px-4 py-2.5 rounded-xl bg-slate-50 border text-sm" />
        </div>
        <textarea name="message" rows="4" required placeholder="اكتب رسالتك..." class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border text-sm"></textarea>
        <button type="submit" class="px-6 py-3 rounded-xl bg-navy text-white text-sm font-extrabold">إرسال الرسالة</button>
      </form>
    </section>
  </main>

  <footer class="border-t border-slate-200 py-6 text-center text-xs text-slate-500">
    {{ $setting?->footer_text ?? '© ' . date('Y') . ' صلاح العمري' }}
  </footer>
</body>
</html>
BLADE,
        ];

        foreach ($views as $relativePath => $content) {
            $fullPath = base_path($relativePath);
            $dir = dirname($fullPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            file_put_contents($fullPath, $content);
        }

        $this->info('VIEWS_OK');
        return self::SUCCESS;
    }
}