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