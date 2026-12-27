@extends('dashboard.layouts.app')
@section('title','روابط التواصل')
@section('content')
@include('dashboard.layouts.partials.alerts')
<form method='POST' action='{{ route('dashboard.social-links.store') }}' class='bg-white dark:bg-slate-900 rounded-2xl p-4 mb-4 flex flex-wrap gap-2'>@csrf<input name='platform' required placeholder='المنصة' class='px-3 py-2 rounded-xl border'/><input name='url' type='url' required placeholder='https://...' class='px-3 py-2 rounded-xl border flex-1'/><button class='px-4 py-2 rounded-xl bg-navy text-white text-xs font-extrabold'>إضافة</button></form>
<div class='bg-white dark:bg-slate-900 rounded-2xl p-4 space-y-2'>@foreach($socialLinks as $l)<div class='flex justify-between items-center border-b pb-2'><span>{{ $l->platform }}</span><form method='POST' action='{{ route('dashboard.social-links.destroy',$l) }}'>@csrf @method('DELETE')<button class='text-rose-600 text-xs font-bold'>حذف</button></form></div>@endforeach</div>
@endsection