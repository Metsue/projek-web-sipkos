@extends('layouts.app')

@section('content')
<div class="grid gap-10 lg:grid-cols-[1.2fr,0.8fr]">
    <section class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <span class="inline-flex rounded-full bg-primary-100 px-4 py-2 text-sm font-semibold text-primary-700">Sistem Informasi Kos</span>
                <h1 class="mt-4 text-4xl font-semibold tracking-tight text-slate-900">Temukan kos ideal dengan mudah.</h1>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-600">Cari kos modern dengan fasilitas lengkap, lokasi strategis, dan sistem booking otomatis.</p>
            </div>
            <div class="hidden rounded-[32px] bg-gradient-to-br from-primary-100 to-primary-200 p-6 text-white shadow-soft lg:block">
                <p class="text-sm uppercase tracking-[0.2em] text-primary-700">Temukan di sekitarmu</p>
                <h2 class="mt-4 text-3xl font-semibold text-slate-900">Upload bukti pembayaran langsung di aplikasi.</h2>
            </div>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary-600">Kos Putra</p>
                <p class="mt-3 text-slate-700">Akomodasi nyaman untuk pria dengan harga terjangkau.</p>
            </div>
            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary-600">Kos Putri</p>
                <p class="mt-3 text-slate-700">Pilihan eksklusif untuk perempuan dengan keamanan ekstra.</p>
            </div>
            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary-600">Kos Campur</p>
                <p class="mt-3 text-slate-700">Lingkungan modern dengan fasilitas lengkap dan ramah mahasiswa.</p>
            </div>
        </div>

        <form action="{{ route('kos.index') }}" method="GET" class="mt-10 space-y-4 rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <div class="grid gap-4 lg:grid-cols-[3fr,2fr,auto]">
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Cari kos</span>
                    <input name="search" type="text" placeholder="Ketik nama atau lokasi kos" value="{{ request('search') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                </label>
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Filter kota</span>
                    <select name="city" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100">
                        <option value="">Semua Kota</option>
                        <option value="Jakarta" {{ request('city') == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                        <option value="Bandung" {{ request('city') == 'Bandung' ? 'selected' : '' }}>Bandung</option>
                        <option value="Yogyakarta" {{ request('city') == 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta</option>
                        <option value="Surabaya" {{ request('city') == 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                    </select>
                </label>
                <button type="submit" class="btn-primary self-end">Cari</button>
            </div>
        </form>
    </section>

    <section class="space-y-6">
        <div class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-soft">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">SIPKOS Insights</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-900">Temukan kos favorit hari ini</h2>
                </div>
                <div class="rounded-3xl bg-primary-50 px-4 py-2 text-sm font-semibold text-primary-800">Modern & Responsif</div>
            </div>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-[28px] bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Kos siap booking</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $featuredKos->count() }}</p>
                </div>
                <div class="rounded-[28px] bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Pencarian mudah</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">100%</p>
                </div>
            </div>
        </div>

        <div class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-soft">
            <h2 class="text-xl font-semibold text-slate-900">Rekomendasi Kos</h2>
            <div class="mt-5 grid gap-4">
                @foreach($featuredKos as $item)
                    @php
                        $imageUrl = $item->image ? (\Illuminate\Support\Str::startsWith($item->image, ['http://','https://']) ? $item->image : asset('storage/'.$item->image)) : 'https://via.placeholder.com/640x400?text=Kos+Tanpa+Gambar';
                    @endphp
                    <a href="{{ route('kos.show', $item->slug) }}" class="group flex flex-col gap-4 rounded-[28px] border border-slate-200 bg-white p-5 transition hover:-translate-y-1 hover:shadow-soft">
                        <div class="overflow-hidden rounded-3xl bg-slate-100"><img src="{{ $imageUrl }}" alt="{{ $item->nama_kos }}" class="h-52 w-full object-cover transition duration-200 group-hover:scale-105" /></div>
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="text-lg font-semibold text-slate-900">{{ $item->nama_kos }}</h3>
                                <p class="text-sm font-semibold text-primary-600">Rp{{ number_format($item->harga_perbulan,0,',','.') }}/bln</p>
                            </div>
                            <p class="mt-2 text-sm text-slate-500">{{ $item->alamat }}</p>
                            <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-500">
                                @foreach($item->fasilitas as $facility)
                                    <span class="rounded-full border border-slate-200 px-3 py-1">{{ $facility->nama_fasilitas }}</span>
                                @endforeach
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
