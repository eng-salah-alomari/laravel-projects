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