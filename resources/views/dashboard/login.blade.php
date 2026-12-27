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
    <input type="email" name="email" value="{{ old('email', 'admin@salahalomari.dev') }}" required autofocus dir="ltr"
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