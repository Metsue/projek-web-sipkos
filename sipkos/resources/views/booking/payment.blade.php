@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-soft">
        <div class="mb-6">
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Pembayaran Booking</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Upload Bukti Pembayaran</h1>
            <p class="mt-2 text-sm text-slate-500">Bayar untuk mengunci kamar kos Anda.</p>
        </div>

        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-slate-500">Nama Kos</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">{{ $booking->kos->nama_kos }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Total Harga</p>
                    <p class="mt-2 text-lg font-semibold text-slate-900">Rp{{ number_format($booking->harga_total,0,',','.') }}</p>
                </div>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-slate-500">Nomor Kamar</p>
                    <p class="mt-2 text-slate-900">{{ $booking->nomor_kamar }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Tanggal Mulai</p>
                    <p class="mt-2 text-slate-900">{{ $booking->tanggal_mulai->format('d M Y') }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('booking.upload-proof', $booking->id) }}" method="POST" enctype="multipart/form-data" class="mt-8 space-y-6">
            @csrf
            <div>
                <label class="text-sm font-medium text-slate-700">Metode Pembayaran</label>
                <select name="metode_pembayaran" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100">
                    <option value="transfer_bank" {{ old('metode_pembayaran') == 'transfer_bank' ? 'selected' : '' }}>Transfer Bank</option>
                    <option value="kartu_kredit" {{ old('metode_pembayaran') == 'kartu_kredit' ? 'selected' : '' }}>Kartu Kredit</option>
                    <option value="e_wallet" {{ old('metode_pembayaran') == 'e_wallet' ? 'selected' : '' }}>E-Wallet</option>
                </select>
                @error('metode_pembayaran')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700">Nomor Rekening / Akun</label>
                <input name="nomor_rekening" type="text" value="{{ old('nomor_rekening') }}" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                @error('nomor_rekening')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700">Upload Bukti Pembayaran</label>
                <input name="bukti_pembayaran" type="file" accept="image/*,.pdf" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary-400 focus:ring-2 focus:ring-primary-100" />
                @error('bukti_pembayaran')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('booking.my-bookings') }}" class="rounded-full border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-primary-200 hover:text-primary-600">Kembali</a>
                <button type="submit" class="btn-primary rounded-full px-8 py-3">Upload Bukti</button>
            </div>
        </form>
    </div>
</div>
@endsection