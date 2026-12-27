@extends('dashboard.layouts.app')
@section('title','الشهادات')
@section('content')
@include('dashboard.layouts.partials.alerts')
<form method='POST' action='{{ route('dashboard.certificates.store') }}' class='bg-white dark:bg-slate-900 rounded-2xl p-4 mb-4 flex flex-wrap gap-2'>@csrf<input name='title' required placeholder='الشهادة' class='px-3 py-2 rounded-xl border'/><input name='issuer' required placeholder='الجهة' class='px-3 py-2 rounded-xl border'/><button class='px-4 py-2 rounded-xl bg-navy text-white text-xs font-extrabold'>إضافة</button></form>
<div class='bg-white dark:bg-slate-900 rounded-2xl p-4 space-y-2'>@foreach($certificates as $c)<div class='flex justify-between items-center border-b pb-2'><span>{{ $c->title }} - {{ $c->issuer }}</span><form method='POST' action='{{ route('dashboard.certificates.destroy',$c) }}'>@csrf @method('DELETE')<button class='text-rose-600 text-xs font-bold'>حذف</button></form></div>@endforeach</div>
@endsection