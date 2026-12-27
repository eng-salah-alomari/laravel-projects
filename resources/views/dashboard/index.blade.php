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