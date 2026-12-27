@extends('dashboard.layouts.app')
@section('title','المهارات')
@section('content')
@include('dashboard.layouts.partials.alerts')
<form method='POST' action='{{ route('dashboard.skills.store') }}' class='bg-white dark:bg-slate-900 rounded-2xl p-4 mb-4 flex flex-wrap gap-2'>@csrf<input name='name' required placeholder='المهارة' class='px-3 py-2 rounded-xl border'/><input name='proficiency' type='number' min='0' max='100' value='85' class='px-3 py-2 rounded-xl border w-28'/><button class='px-4 py-2 rounded-xl bg-navy text-white text-xs font-extrabold'>إضافة</button></form>
<div class='bg-white dark:bg-slate-900 rounded-2xl p-4 space-y-2'>@foreach($skills as $s)<div class='flex justify-between items-center border-b pb-2'><span>{{ $s->name }} ({{ $s->proficiency }}%)</span><form method='POST' action='{{ route('dashboard.skills.destroy',$s) }}'>@csrf @method('DELETE')<button class='text-rose-600 text-xs font-bold'>حذف</button></form></div>@endforeach</div>
@endsection