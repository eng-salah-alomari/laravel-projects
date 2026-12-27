@extends('dashboard.layouts.app')
@section('title','التعليم')
@section('content')
@include('dashboard.layouts.partials.alerts')
<form method='POST' action='{{ route('dashboard.educations.store') }}' class='bg-white dark:bg-slate-900 rounded-2xl p-4 mb-4 flex flex-wrap gap-2'>@csrf<input name='degree' required placeholder='الدرجة' class='px-3 py-2 rounded-xl border'/><input name='institution' required placeholder='المؤسسة' class='px-3 py-2 rounded-xl border'/><button class='px-4 py-2 rounded-xl bg-navy text-white text-xs font-extrabold'>إضافة</button></form>
<div class='bg-white dark:bg-slate-900 rounded-2xl p-4 space-y-2'>@foreach($educations as $e)<div class='flex justify-between items-center border-b pb-2'><span>{{ $e->degree }} - {{ $e->institution }}</span><form method='POST' action='{{ route('dashboard.educations.destroy',$e) }}'>@csrf @method('DELETE')<button class='text-rose-600 text-xs font-bold'>حذف</button></form></div>@endforeach</div>
@endsection