@extends('dashboard.layouts.app')
@section('title','التصنيفات')
@section('content')
@include('dashboard.layouts.partials.alerts')
<form method='POST' action='{{ route('dashboard.categories.store') }}' class='bg-white dark:bg-slate-900 rounded-2xl p-4 mb-4 flex gap-2'>@csrf<input name='name' required placeholder='اسم التصنيف' class='px-3 py-2 rounded-xl border flex-1'/><button class='px-4 py-2 rounded-xl bg-navy text-white text-xs font-extrabold'>إضافة</button></form>
<div class='bg-white dark:bg-slate-900 rounded-2xl p-4 space-y-2'>@foreach($categories as $c)<div class='flex justify-between items-center border-b pb-2'><span>{{ $c->name }}</span><form method='POST' action='{{ route('dashboard.categories.destroy',$c) }}'>@csrf @method('DELETE')<button class='text-rose-600 text-xs font-bold'>حذف</button></form></div>@endforeach</div>
@endsection