@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Tambah Fasilitas</p>
        <h1 class="mt-2 text-3xl font-semibold text-slate-900">Tambah fasilitas baru</h1>
    </div>

    <form action="{{ route('admin.fasilitas.store') }}" method="POST" class="rounded-[28px] border border-slate-200 bg-white p-8 shadow-sm space-y-6">
        @csrf
        <div>
            <label class="text-sm font-medium text-slate-700">Nama Fasilitas</label>
            <input name="nama_fasilitas" type="text" value="{{ old('nama_fasilitas') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" required />
            @error('nama_fasilitas')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="text-sm font-medium text-slate-700">Icon</label>
            <input name="icon" type="text" value="{{ old('icon') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" placeholder="Misal: fas fa-wifi" />
            @error('icon')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-outline-primary rounded-full px-6 py-3 text-sm font-semibold text-primary-600">Batal</a>
            <button type="submit" class="btn-primary rounded-full px-6 py-3">Simpan</button>
        </div>
    </form>
</div>
@endsection