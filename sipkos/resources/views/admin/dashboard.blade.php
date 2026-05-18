@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Admin Dashboard</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Selamat datang, {{ auth()->user()->name }}</h1>
                <p class="mt-2 text-sm text-slate-500">Kelola data kos, booking, pembayaran, dan pengguna dengan mudah.</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <a href="{{ route('admin.kos.create') }}" class="btn-primary inline-flex items-center justify-center px-6 py-3">Tambah Kos</a>
                <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-outline-primary inline-flex items-center justify-center px-6 py-3 text-primary-600">Tambah Fasilitas</a>
            </div>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-4">
        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm text-slate-500">Total Kos</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalKos }}</p>
        </div>
        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm text-slate-500">Total Booking</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalBooking }}</p>
        </div>
        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm text-slate-500">Total User</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalUser }}</p>
        </div>
        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm text-slate-500">Pendapatan</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">Rp{{ number_format($totalRevenue,0,',','.') }}</p>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Booking Terbaru</h2>
                <a href="{{ route('admin.booking.index') }}" class="text-sm font-semibold text-primary-600">Lihat semua</a>
            </div>
            <div class="mt-6 space-y-4">
                @forelse($recentBookings as $booking)
                    <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-900">{{ $booking->kos->nama_kos }}</p>
                        <p class="text-sm text-slate-500">{{ $booking->user->name }} • {{ ucfirst($booking->status) }}</p>
                        <p class="mt-2 text-sm text-slate-600">Rp{{ number_format($booking->harga_total,0,',','.') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada booking terbaru.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Statistik Cepat</h2>
                <span class="rounded-full bg-primary-100 px-3 py-1 text-xs font-semibold text-primary-700">Realtime</span>
            </div>
            <div class="mt-6 grid gap-4">
                <div class="rounded-[24px] border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Kos</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ $totalKos }}</p>
                </div>
                <div class="rounded-[24px] border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Booking</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ $totalBooking }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection