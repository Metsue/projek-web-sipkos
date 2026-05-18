@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Booking</p>
        <h1 class="mt-3 text-3xl font-semibold text-slate-900">Form Pemesanan Kos</h1>
        <p class="mt-3 text-sm text-slate-500">Lengkapi data bookingmu dengan desain modern, praktis, dan responsif.</p>

        <div class="mt-6 rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <h2 class="text-lg font-semibold text-slate-900">{{ $kos->nama_kos }}</h2>
            <p class="mt-2 text-sm text-slate-600">{{ $kos->alamat }}, {{ $kos->kota }}</p>
            <p class="mt-3 text-xl font-semibold text-slate-900">Rp{{ number_format($kos->harga_perbulan,0,',','.') }}/bulan</p>
        </div>

        <form action="{{ route('booking.store', $kos->slug) }}" method="POST" class="mt-10 space-y-6">
            @csrf
            <div class="grid gap-6 lg:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Nomor Kamar</span>
                    <input name="nomor_kamar" type="text" value="{{ old('nomor_kamar') }}" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                    @error('nomor_kamar')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Tanggal Mulai</span>
                    <input name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai') }}" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                    @error('tanggal_mulai')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Durasi</span>
                    <select name="durasi" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100">
                        <option value="1bulan" {{ old('durasi') == '1bulan' ? 'selected' : '' }}>1 Bulan</option>
                        <option value="3bulan" {{ old('durasi') == '3bulan' ? 'selected' : '' }}>3 Bulan</option>
                        <option value="6bulan" {{ old('durasi') == '6bulan' ? 'selected' : '' }}>6 Bulan</option>
                        <option value="1tahun" {{ old('durasi') == '1tahun' ? 'selected' : '' }}>1 Tahun</option>
                    </select>
                    @error('durasi')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Catatan Tambahan</span>
                    <textarea name="catatan" rows="4" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100">{{ old('catatan') }}</textarea>
                </label>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Metode Pembayaran</span>
                    <select name="payment_method" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100">
                        <option value="transfer_bank" {{ old('payment_method') == 'transfer_bank' ? 'selected' : '' }}>Transfer Bank</option>
                        <option value="kartu_kredit" {{ old('payment_method') == 'kartu_kredit' ? 'selected' : '' }}>Kartu Kredit</option>
                        <option value="e_wallet" {{ old('payment_method') == 'e_wallet' ? 'selected' : '' }}>E-Wallet</option>
                    </select>
                    @error('payment_method')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Nomor Rekening / Akun</span>
                    <input name="nomor_rekening" type="text" value="{{ old('nomor_rekening') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                </label>
            </div>

            <div>
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Upload Bukti Pembayaran</span>
                    <input name="bukti_pembayaran" type="file" accept="image/*,.pdf" class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                    @error('bukti_pembayaran')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </label>
            </div>

            <div class="rounded-[28px] bg-slate-50 p-6 text-sm text-slate-700">
                <p class="font-semibold text-slate-900">Informasi Pembayaran</p>
                <p class="mt-2">Harga per bulan: Rp{{ number_format($kos->harga_perbulan,0,',','.') }}</p>
                <p class="text-sm text-slate-500">Pembayaran akan diverifikasi oleh admin setelah upload bukti.</p>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('kos.show', $kos->slug) }}" class="rounded-full border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-primary-200 hover:text-primary-600">Kembali</a>
                <button type="submit" class="btn-primary rounded-full px-8 py-3">Submit Booking</button>
            </div>
        </form>
    </div>
</div>
@endsection
