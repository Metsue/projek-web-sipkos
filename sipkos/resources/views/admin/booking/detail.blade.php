@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Detail Booking</p>
        <h1 class="mt-2 text-3xl font-semibold text-slate-900">Booking #{{ $booking->id }}</h1>
    </div>

    <div class="rounded-[28px] border border-slate-200 bg-white p-8 shadow-sm">
        <div class="grid gap-6 lg:grid-cols-2">
            <div>
                <p class="text-sm text-slate-500">User</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $booking->user->name }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $booking->user->email }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Kos</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $booking->kos->nama_kos }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $booking->kos->kota }}</p>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div>
                <p class="text-sm text-slate-500">Total Harga</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">Rp{{ number_format($booking->harga_total,0,',','.') }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Status Booking</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ ucfirst($booking->status) }}</p>
            </div>
        </div>

        @if($booking->payment)
            <div class="mt-6 rounded-[24px] border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm text-slate-500">Bukti Pembayaran</p>
                <p class="mt-2 text-sm text-slate-900">{{ ucfirst($booking->payment->status_pembayaran) }}</p>
                <div class="mt-4">
                    <a href="{{ asset('storage/' . $booking->payment->bukti_pembayaran) }}" target="_blank" class="text-primary-600 hover:underline">Lihat Bukti Pembayaran</a>
                </div>
            </div>
        @else
            <div class="mt-6 rounded-[24px] border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm text-slate-500">Belum ada bukti pembayaran yang diunggah.</p>
            </div>
        @endif

        <div class="mt-6 flex flex-wrap gap-3">
            <form action="{{ route('admin.booking.approve', $booking->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn-primary rounded-full px-6 py-3">Konfirmasi</button>
            </form>
            <form action="{{ route('admin.booking.reject', $booking->id) }}" method="POST">
                @csrf
                <button type="submit" class="rounded-full border border-rose-300 px-6 py-3 text-rose-700 transition hover:bg-rose-50">Tolak</button>
            </form>
        </div>
    </div>
</div>
@endsection