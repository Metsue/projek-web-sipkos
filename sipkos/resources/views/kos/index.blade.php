@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Daftar Kos</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Temukan kos nyaman di dekatmu</h1>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row">
            <form action="{{ route('kos.index') }}" method="GET" class="flex w-full gap-2 rounded-full border border-slate-200 bg-white p-2 shadow-sm sm:w-auto">
                <input type="text" name="search" placeholder="Cari nama atau alamat" value="{{ request('search') }}" class="w-full rounded-full border-none bg-transparent px-4 py-3 text-sm text-slate-900 outline-none" />
                <button type="submit" class="rounded-full bg-primary-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-primary-600">Filter</button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach($kosList as $kos)
            <article class="group overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-soft">
                <div class="overflow-hidden"><img src="{{ $kos->image }}" alt="{{ $kos->name }}" class="h-52 w-full object-cover transition duration-300 group-hover:scale-105" /></div>
                <div class="p-6">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary-600">{{ $kos->gender }} | {{ $kos->city }}</p>
                    <h2 class="mt-3 text-xl font-semibold text-slate-900">{{ $kos->name }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($kos->address, 60) }}</p>
                    <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-500">
                        @foreach($kos->facilities as $facility)
                            <span class="rounded-full border border-slate-200 px-3 py-1">{{ $facility }}</span>
                        @endforeach
                    </div>
                    <div class="mt-6 flex items-center justify-between gap-4">
                        <span class="text-lg font-semibold text-slate-900">Rp{{ number_format($kos->price,0,',','.') }}/bln</span>
                        <a href="{{ route('kos.show', $kos->slug) }}" class="rounded-full bg-primary-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-primary-600">Lihat Detail</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-8">{{ $kosList->withQueryString()->links() }}</div>
</div>
@endsection
