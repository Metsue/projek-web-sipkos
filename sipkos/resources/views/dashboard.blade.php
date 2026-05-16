@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Dashboard</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Halo, {{ auth()->user()->name }}</h1>
                <p class="mt-2 text-sm text-slate-500">Lihat ringkasan booking dan detail kos Anda.</p>
            </div>
            <a href="{{ route('kos.index') }}" class="btn-primary inline-flex px-6 py-3">Cari Kos Lagi</a>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-4">
        <div class="card-surface">
            <p class="text-sm text-slate-500">Total Kost </p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalKos }}</p>
        </div>
        <div class="card-surface">
            <p class="text-sm text-slate-500">Total Kamar</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalRooms }}</p>
        </div>
        <div class="card-surface">
            <p class="text-sm text-slate-500">Total Booking</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalBooking }}</p>
        </div>
        <div class="card-surface">
            <p class="text-sm text-slate-500">Total Pendapatan</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">Rp{{ number_format($totalRevenue,0,',','.') }}</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="card-surface">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Booking Terbaru</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-900">Ringkasan terbaru</h2>
                </div>
                <span class="rounded-full bg-primary-100 px-3 py-1 text-xs font-semibold text-primary-700">Live</span>
            </div>
            <div class="mt-6 space-y-4">
                @forelse($latestBookings as $booking)
                    <div class="rounded-3xl border border-slate-200 bg-white p-4">
                        <p class="text-sm font-semibold text-slate-900">{{ $booking->kos->name }}</p>
                        <p class="text-sm text-slate-500">{{ $booking->room_number }} • {{ $booking->status }}</p>
                        <p class="mt-2 text-sm text-slate-600">Total: Rp{{ number_format($booking->total_price,0,',','.') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada booking terbaru.</p>
                @endforelse
            </div>
        </div>

        <div class="card-surface">
            <h2 class="text-xl font-semibold text-slate-900">Rekomendasi Kos</h2>
            <div class="mt-6 grid gap-4">
                @foreach($featuredKos as $item)
                    <a href="{{ route('kos.show', $item->slug) }}" class="rounded-3xl border border-slate-200 bg-slate-50 p-4 transition hover:border-primary-300">
                        <p class="text-sm font-semibold text-slate-900">{{ $item->name }}</p>
                        <p class="mt-1 text-sm text-slate-500">Rp{{ number_format($item->price,0,',','.') }}/bln</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
