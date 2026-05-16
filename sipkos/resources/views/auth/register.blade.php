@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-xl rounded-[28px] border border-slate-200 bg-white p-10 shadow-soft">
    <div class="text-center">
        <div class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-3xl bg-primary-50 text-primary-600 shadow-sm">
            <span class="text-2xl font-semibold">S</span>
        </div>
        <h1 class="text-3xl font-semibold text-slate-900">Daftar sebagai pengguna</h1>
        <p class="mt-2 text-sm text-slate-500">Buat akun untuk mulai mencari dan booking kos.</p>
    </div>

    <form action="{{ route('register.post') }}" method="POST" class="mt-10 space-y-6">
        @csrf
        <div class="space-y-2">
            <label for="name" class="text-sm font-medium text-slate-700">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
            @error('name')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-2">
            <label for="email" class="text-sm font-medium text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
            @error('email')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-2">
            <label for="password" class="text-sm font-medium text-slate-700">Password</label>
            <input id="password" name="password" type="password" required class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
            @error('password')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-2">
            <label for="password_confirmation" class="text-sm font-medium text-slate-700">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
        </div>

        <button type="submit" class="btn-primary w-full">Buat Akun</button>

        <p class="text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-primary-600 hover:text-primary-700">Masuk</a></p>
    </form>
</div>
@endsection
