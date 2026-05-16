@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Booking</p>
        <h1 class="mt-3 text-3xl font-semibold text-slate-900">Form Pemesanan Kos</h1>
        <p class="mt-3 text-sm text-slate-500">Lengkapi data bookingmu dengan desain modern, praktis, dan responsif.</p>

        <form action="{{ route('bookings.store', $kos->slug) }}" method="POST" enctype="multipart/form-data" class="mt-10 space-y-6">
            @csrf
            <div class="grid gap-6 lg:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Nama Penyewa</span>
                    <input name="tenant_name" type="text" value="{{ old('tenant_name', auth()->user()->name ?? '') }}" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                    @error('tenant_name')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Tanggal Masuk</span>
                    <input name="start_date" type="date" value="{{ old('start_date') }}" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                    @error('start_date')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Durasi Sewa (bulan)</span>
                    <input name="duration_months" type="number" min="1" value="{{ old('duration_months', 1) }}" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                    @error('duration_months')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Metode Pembayaran</span>
                    <select name="payment_method" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100">
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="E-Wallet">E-Wallet</option>
                        <option value="Cash">Cash</option>
                    </select>
                    @error('payment_method')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
            </div>

            <div>
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Upload Bukti Pembayaran</span>
                    <input name="payment_proof" type="file" accept="image/*,.pdf" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                    @error('payment_proof')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
            </div>

            <div class="rounded-[28px] bg-slate-50 p-6 text-sm text-slate-700">
                <p class="font-semibold text-slate-900">Total Harga</p>
                <p class="mt-2">Rp{{ number_format($totalPrice,0,',','.') }} untuk {{ old('duration_months', 1) }} bulan.</p>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('kos.show', $kos->slug) }}" class="rounded-full border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-primary-200 hover:text-primary-600">Kembali</a>
                <button type="submit" class="btn-primary rounded-full px-8 py-3">Booking</button>
            </div>
        </form>
    </div>
</div>
@endsection
