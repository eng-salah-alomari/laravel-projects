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
        <a href="#career" class="hover:text-navy">الخبرات</a>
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