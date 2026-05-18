@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Fasilitas</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Kelola fasilitas kos</h1>
        </div>
        <a href="{{ route('admin.fasilitas.create') }}" class="btn-primary inline-flex px-6 py-3">Tambah Fasilitas</a>
    </div>

    <div class="overflow-x-auto rounded-[28px] border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50 text-left text-sm text-slate-500">
                <tr>
                    <th class="px-6 py-4">Nama Fasilitas</th>
                    <th class="px-6 py-4">Icon</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm text-slate-700">
                @foreach($fasilitas as $item)
                    <tr>
                        <td class="px-6 py-4">{{ $item->nama_fasilitas }}</td>
                        <td class="px-6 py-4">{{ $item->icon ?? '—' }}</td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('admin.fasilitas.edit', $item->id) }}" class="rounded-full bg-primary-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-600">Edit</a>
                            <form action="{{ route('admin.fasilitas.delete', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus fasilitas ini?');">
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

    <div>{{ $fasilitas->links() }}</div>
</div>
@endsection