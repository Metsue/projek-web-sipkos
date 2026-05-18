@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Dashboard</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Halo, {{ auth()->user()->name }}</h1>
                <p class="mt-2 text-sm text-slate-500">Lihat ringkasan pemesanan kos dan status pembayaran Anda.</p>
            </div>
            <a href="{{ route('kos.index') }}" class="btn-primary inline-flex px-6 py-3">Cari Kos Lagi</a>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm text-slate-500">Total Booking</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $bookings->count() }}</p>
        </div>
        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm text-slate-500">Booking Pending</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $bookings->where('status', 'pending')->count() }}</p>
        </div>
        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm text-slate-500">Booking Dikonfirmasi</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $bookings->where('status', 'confirmed')->count() }}</p>
        </div>
    </div>

    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Booking Terakhir</p>
                <h2 class="mt-2 text-xl font-semibold text-slate-900">Ringkasan terbaru</h2>
            </div>
            <a href="{{ route('booking.my-bookings') }}" class="text-sm font-semibold text-primary-600">Lihat semua</a>
        </div>

        <div class="mt-6 space-y-4">
            @forelse($bookings as $booking)
                <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-slate-500">{{ $booking->kos->nama_kos }}</p>
                            <h3 class="text-lg font-semibold text-slate-900">Kamar {{ $booking->nomor_kamar }}</h3>
                        </div>
                        <span class="rounded-full bg-primary-100 px-4 py-2 text-sm font-semibold text-primary-700">{{ ucfirst($booking->status) }}</span>
                    </div>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <p class="text-sm text-slate-600">Durasi: {{ str_replace('bulan', ' bulan', $booking->durasi) }}</p>
                        <p class="text-sm text-slate-600">Total: Rp{{ number_format($booking->harga_total,0,',','.') }}</p>
                        <p class="text-sm text-slate-600">Mulai: {{ $booking->tanggal_mulai->format('d M Y') }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">Anda belum memiliki booking. Temukan kos pilihanmu sekarang.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
