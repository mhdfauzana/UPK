@extends('layouts.app')

@section('title', 'Masuk Admin UPIL')

@section('content')
<section class="mx-auto max-w-md px-4 py-12">
    <h1 class="mb-6 text-2xl font-bold text-navy-900 dark:text-white">Masuk Admin UPIL</h1>
    <form action="{{ route('admin.login.store') }}" method="POST" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 dark:border-navy-800 dark:bg-navy-900">
        @csrf
        @foreach($errors->all() as $error)
            <p role="alert" class="text-sm text-rose-700 dark:text-rose-300">{{ $error }}</p>
        @endforeach
        <label class="block text-sm font-semibold">
            Email admin
            <input name="email" type="email" value="{{ old('email') }}" autocomplete="username" required class="mt-1 w-full rounded-lg border border-slate-300 bg-white p-2.5 dark:border-navy-700 dark:bg-navy-950">
        </label>
        <label class="block text-sm font-semibold">
            Kata sandi
            <input name="password" type="password" autocomplete="current-password" required class="mt-1 w-full rounded-lg border border-slate-300 bg-white p-2.5 dark:border-navy-700 dark:bg-navy-950">
        </label>
        <button class="w-full rounded-lg bg-gold-500 p-2.5 text-sm font-bold text-navy-950">Masuk</button>
    </form>
</section>
@endsection
