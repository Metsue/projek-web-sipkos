@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Edit Kos</p>
        <h1 class="mt-2 text-3xl font-semibold text-slate-900">Perbarui detail kos</h1>
    </div>

    <form action="{{ route('admin.kos.update', $kos->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin.kos.form')
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.kos.index') }}" class="btn btn-outline-primary rounded-full px-6 py-3 text-sm font-semibold text-primary-600">Batal</a>
            <button type="submit" class="btn-primary rounded-full px-6 py-3">Perbarui Kos</button>
        </div>
    </form>
</div>
@endsection