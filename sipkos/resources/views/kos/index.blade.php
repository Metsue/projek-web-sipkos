@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Daftar Kos</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Temukan kos nyaman di dekatmu</h1>
            <p class="mt-2 text-sm text-slate-500">Gunakan pencarian lokasi dan filter harga untuk menemukan kos terbaik.</p>
        </div>
        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-primary text-primary-600">Profil Saya</a>
    </div>

    <div class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-soft">
        <form action="{{ route('kos.index') }}" method="GET" class="grid gap-4 lg:grid-cols-[1.5fr,1fr,1fr,auto]">
            <label class="block">
                <span class="text-sm font-medium text-slate-700">Cari nama atau alamat</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: Bandung" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
            </label>
            <label class="block">
                <span class="text-sm font-medium text-slate-700">Kota</span>
                <select name="city" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100">
                    <option value="">Semua Kota</option>
                    @foreach($allKota as $kota)
                        <option value="{{ $kota }}" {{ request('city') == $kota ? 'selected' : '' }}>{{ $kota }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-sm font-medium text-slate-700">Tipe kos</span>
                <select name="tipe_kos" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100">
                    <option value="">Semua Tipe</option>
                    @foreach($allTipeKos as $key => $label)
                        <option value="{{ $key }}" {{ request('tipe_kos') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="btn-primary rounded-full px-6 py-3">Terapkan</button>
        </form>
    </div>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse($kosList as $kos)
            @php
                $imageUrl = $kos->image ? (\Illuminate\Support\Str::startsWith($kos->image, ['http://','https://']) ? $kos->image : asset('storage/'.$kos->image)) : 'https://via.placeholder.com/640x400?text=Kos+Tanpa+Gambar';
            @endphp
            <article class="group overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-soft">
                <div class="overflow-hidden"><img src="{{ $imageUrl }}" alt="{{ $kos->nama_kos }}" class="h-52 w-full object-cover transition duration-300 group-hover:scale-105" /></div>
                <div class="p-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary-600">{{ ucfirst($kos->tipe_kos) }} | {{ $kos->kota }}</p>
                    <h2 class="mt-3 text-xl font-semibold text-slate-900">{{ $kos->nama_kos }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($kos->alamat, 60) }}</p>
                    <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-500">
                        @foreach($kos->fasilitas as $facility)
                            <span class="rounded-full border border-slate-200 px-3 py-1">{{ $facility->nama_fasilitas }}</span>
                        @endforeach
                    </div>
                    <div class="mt-6 flex items-center justify-between gap-4">
                        <span class="text-lg font-semibold text-slate-900">Rp{{ number_format($kos->harga_perbulan,0,',','.') }}/bln</span>
                        <a href="{{ route('kos.show', $kos->slug) }}" class="rounded-full bg-primary-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-primary-600">Lihat Detail</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-[28px] border border-slate-200 bg-white p-8 text-center text-slate-600 shadow-sm">
                Tidak ada kos yang ditemukan. Coba ubah filter atau lokasi pencarian.
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $kosList->withQueryString()->links() }}</div>
</div>
@endsection
