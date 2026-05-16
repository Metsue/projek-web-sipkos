@extends('layouts.app')

@section('content')
<div class="grid gap-8 lg:grid-cols-[1.4fr,0.9fr]">
    <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-soft">
        <div class="overflow-hidden rounded-[28px] border border-slate-200">
            <img src="{{ $kos->image }}" alt="{{ $kos->name }}" class="h-96 w-full object-cover" />
        </div>
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            @foreach($gallery as $item)
                <img src="{{ $item }}" alt="Gallery {{ $loop->iteration }}" class="h-32 w-full rounded-3xl object-cover" />
            @endforeach
        </div>
    </section>

    <aside class="space-y-6 rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="space-y-3">
            <span class="inline-flex rounded-full bg-primary-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-primary-700">{{ $kos->gender }}</span>
            <h1 class="text-3xl font-semibold text-slate-900">{{ $kos->name }}</h1>
            <p class="text-sm text-slate-500">{{ $kos->address }}</p>
            <p class="text-3xl font-semibold text-slate-900">Rp{{ number_format($kos->price,0,',','.') }}/bln</p>
        </div>

        <div class="rounded-[28px] bg-slate-50 p-6">
            <h2 class="text-lg font-semibold text-slate-900">Fasilitas Utama</h2>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                @foreach($kos->facilities as $facility)
                    <div class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-4 py-3">{{ $facility }}</div>
                @endforeach
            </div>
        </div>

        <div class="rounded-[28px] bg-slate-50 p-6">
            <h2 class="text-lg font-semibold text-slate-900">Aturan Kos</h2>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                @foreach($kos->rules as $rule)
                    <div class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white px-4 py-3">{{ $rule }}</div>
                @endforeach
            </div>
        </div>

        <a href="{{ route('bookings.create', $kos->slug) }}" class="btn-primary w-full text-center">Booking Sekarang</a>
    </aside>
</div>
@endsection
