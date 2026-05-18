@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Manajemen Kos</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Kelola semua kos</h1>
        </div>
        <a href="{{ route('admin.kos.create') }}" class="btn-primary inline-flex px-6 py-3">Tambah Kos Baru</a>
    </div>

    <div class="overflow-x-auto rounded-[28px] border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50 text-left text-sm text-slate-500">
                <tr>
                    <th class="px-6 py-4">Nama Kos</th>
                    <th class="px-6 py-4">Kota</th>
                    <th class="px-6 py-4">Harga/Bulan</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Fasilitas</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm text-slate-700">
                @foreach($kosList as $kos)
                    <tr>
                        <td class="px-6 py-4 font-semibold text-slate-900">{{ $kos->nama_kos }}</td>
                        <td class="px-6 py-4">{{ $kos->kota }}</td>
                        <td class="px-6 py-4">Rp{{ number_format($kos->harga_perbulan,0,',','.') }}</td>
                        <td class="px-6 py-4">{{ ucfirst($kos->status) }}</td>
                        <td class="px-6 py-4">
                            {{ $kos->fasilitas->pluck('nama_fasilitas')->join(', ') }}
                        </td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('admin.kos.edit', $kos->id) }}" class="rounded-full bg-primary-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-600">Edit</a>
                            <form action="{{ route('admin.kos.delete', $kos->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus kos ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full bg-rose-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>{{ $kosList->links() }}</div>
</div>
@endsection