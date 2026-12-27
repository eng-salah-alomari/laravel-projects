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