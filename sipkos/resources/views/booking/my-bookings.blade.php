@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Booking Saya</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Riwayat pemesanan</h1>
                <p class="mt-2 text-sm text-slate-500">Kelola semua booking kos Anda di satu tempat.</p>
            </div>
            <a href="{{ route('kos.index') }}" class="btn btn-outline-primary text-primary-600">Temukan Kos Baru</a>
        </div>
    </div>

    <div class="grid gap-6">
        @forelse($bookings as $booking)
            <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">{{ $booking->kos->nama_kos }}</h2>
                        <p class="mt-1 text-sm text-slate-500">Kamar {{ $booking->nomor_kamar }} • {{ $booking->kos->kota }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-primary-100 px-4 py-2 text-sm font-semibold text-primary-700">{{ ucfirst($booking->status) }}</span>
                        @if($booking->status === 'pending')
                            <a href="{{ route('booking.payment', $booking->id) }}" class="rounded-full bg-primary-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-600">Bayar</a>
                        @endif
                        <a href="{{ route('booking.payment', $booking->id) }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-primary-300 hover:text-primary-600">Detail</a>
                    </div>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-slate-500">Tanggal Mulai</p>
                        <p class="mt-2 text-slate-900">{{ $booking->tanggal_mulai->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Total Harga</p>
                        <p class="mt-2 text-slate-900">Rp{{ number_format($booking->harga_total,0,',','.') }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-8 text-center text-slate-500">
                Belum ada booking tersedia. Temukan kos impianmu sekarang.
            </div>
        @endforelse
    </div>
</div>
@endsection