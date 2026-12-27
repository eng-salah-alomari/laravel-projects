@extends('dashboard.layouts.app')
@section('title','الرسائل')
@section('content')
@include('dashboard.layouts.partials.alerts')
<div class='bg-white dark:bg-slate-900 rounded-2xl p-4 space-y-3'>@forelse($messages as $m)<div class='border-b pb-3 flex justify-between items-start'><div><div class='font-bold'>{{ $m->name }} — {{ $m->subject }}</div><div class='text-xs text-slate-500'>{{ $m->email }} | {{ $m->status }}</div><p class='text-sm mt-1'>{{ $m->message }}</p></div><form method='POST' action='{{ route('dashboard.messages.destroy',$m) }}'>@csrf @method('DELETE')<button class='text-rose-600 text-xs font-bold'>حذف</button></form></div>@empty<p class='text-sm text-slate-500'>لا توجد رسائل.</p>@endforelse</div>
@endsection