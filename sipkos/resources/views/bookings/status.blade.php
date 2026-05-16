@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl rounded-[32px] border border-slate-200 bg-white p-10 shadow-soft">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Status Booking</p>
            <h1 class="mt-3 text-3xl font-semibold text-slate-900">Status Pemesanan Anda</h1>
        </div>
        <div class="rounded-3xl bg-primary-50 px-4 py-2 text-sm font-semibold text-primary-700">{{ $booking->status }}</div>
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-2">
        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm font-semibold text-slate-500">Nama Kos</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $booking->kos->name }}</p>
        </div>
        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm font-semibold text-slate-500">Nomor Kamar</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $booking->room_number }}</p>
        </div>
        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm font-semibold text-slate-500">Total Pembayaran</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">Rp{{ number_format($booking->total_price,0,',','.') }}</p>
        </div>
        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm font-semibold text-slate-500">Tanggal Mulai</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $booking->start_date->format('d M Y') }}</p>
        </div>
    </div>

    <div class="mt-8 flex justify-end">
        <a href="{{ route('dashboard') }}" class="rounded-full bg-primary-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-primary-600">Kembali ke Dashboard</a>
    </div>
</div>
@endsection
