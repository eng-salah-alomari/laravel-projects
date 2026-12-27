@extends('dashboard.layouts.app')
@section('title','الملف الشخصي')
@section('content')
@include('dashboard.layouts.partials.alerts')
<form method='POST' action='{{ route('dashboard.profile.update') }}' enctype='multipart/form-data' class='bg-white dark:bg-slate-900 rounded-2xl p-6 space-y-4'>@csrf @method('PUT')
<input name='name' value='{{ old('name',$profile->full_name) }}' required class='w-full px-4 py-2 rounded-xl border'/>
<input name='email' type='email' value='{{ old('email',$profile->email) }}' required class='w-full px-4 py-2 rounded-xl border'/>
<input name='job_title' value='{{ old('job_title',$profile->job_title) }}' class='w-full px-4 py-2 rounded-xl border'/>
<textarea name='bio' rows='3' class='w-full px-4 py-2 rounded-xl border'>{{ old('bio',$profile->bio) }}</textarea>
<input type='file' name='avatar' accept='image/*'/><input type='file' name='cv_file' accept='application/pdf'/>
<button class='px-5 py-2.5 rounded-xl bg-navy text-white text-xs font-extrabold'>حفظ</button></form>
@endsection