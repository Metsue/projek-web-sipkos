@extends('layouts.app')

@section('content')
<div class="grid gap-10 lg:grid-cols-[1.2fr,0.8fr]">
    <section class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <span class="inline-flex rounded-full bg-primary-100 px-4 py-2 text-sm font-semibold text-primary-700">Sistem Informasi Kos</span>
                <h1 class="mt-4 text-4xl font-semibold tracking-tight text-slate-900">Temukan kos ideal dengan mudah.</h1>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-600">Cari tempat tinggal nyaman dan pesan secara online. Desain modern, card-based, responsif untuk semua perangkat.</p>
            </div>
            <div class="hidden rounded-[32px] bg-gradient-to-br from-primary-100 to-primary-200 p-6 text-white shadow-soft lg:block">
                <p class="text-sm uppercase tracking-[0.2em] text-primary-700">Kamar favorit</p>
                <h2 class="mt-4 text-3xl font-semibold text-slate-900">Mulai pencarian kos-mu sekarang.</h2>
            </div>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div class="glass-card">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary-600">Kos Putra</p>
                <p class="mt-3 text-slate-700">Pilihan kos putra bersih, nyaman, dan terjangkau.</p>
            </div>
            <div class="glass-card">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary-600">Kos Putri</p>
                <p class="mt-3 text-slate-700">Kos putri aman dengan fasilitas lengkap.</p>
            </div>
            <div class="glass-card">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary-600">Kos Campur</p>
                <p class="mt-3 text-slate-700">Pilihan luas untuk kos campur dengan lingkungan modern.</p>
            </div>
        </div>

        <form action="{{ route('kos.index') }}" method="GET" class="mt-10 space-y-4 rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <div class="grid gap-4 md:grid-cols-[2fr,1fr,auto]">
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Cari kos</span>
                    <input name="search" type="text" placeholder="Ketik nama atau lokasi kos" value="{{ request('search') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                </label>
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Filter lokasi</span>
                    <select name="city" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100">
                        <option value="">Semua Kota</option>
                        <option value="Jakarta">Jakarta</option>
                        <option value="Bandung">Bandung</option>
                        <option value="Yogyakarta">Yogyakarta</option>
                        <option value="Surabaya">Surabaya</option>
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
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Ringkasan Hari Ini</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-900">Tren pencarian kos</h2>
                </div>
                <div class="rounded-3xl bg-primary-50 px-4 py-2 text-sm font-semibold text-primary-800">Soft design</div>
            </div>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-[28px] bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Kos tersedia</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">24</p>
                </div>
                <div class="rounded-[28px] bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">User baru</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">1.2K</p>
                </div>
            </div>
        </div>

        <div class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-soft">
            <h2 class="text-xl font-semibold text-slate-900">Rekomendasi Kos</h2>
            <div class="mt-5 grid gap-4">
                @foreach($featuredKos as $item)
                    <a href="{{ route('kos.show', $item->slug) }}" class="group flex flex-col gap-4 rounded-[28px] border border-slate-200 bg-white p-5 transition hover:-translate-y-1 hover:shadow-soft">
                        <div class="overflow-hidden rounded-3xl bg-slate-100"><img src="{{ $item->image }}" alt="{{ $item->name }}" class="h-52 w-full object-cover transition duration-200 group-hover:scale-105" /></div>
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="text-lg font-semibold text-slate-900">{{ $item->name }}</h3>
                                <p class="text-sm font-semibold text-primary-600">Rp{{ number_format($item->price,0,',','.') }}/bln</p>
                            </div>
                            <p class="mt-2 text-sm text-slate-500">{{ $item->address }}</p>
                            <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-500">
                                @foreach($item->facilities as $facility)
                                    <span class="rounded-full border border-slate-200 px-3 py-1">{{ $facility }}</span>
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
