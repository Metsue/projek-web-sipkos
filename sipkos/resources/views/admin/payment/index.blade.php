@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Pembayaran</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Verifikasi pembayaran</h1>
        </div>
    </div>

    <div class="overflow-x-auto rounded-[28px] border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50 text-left text-sm text-slate-500">
                <tr>
                    <th class="px-6 py-4">Booking</th>
                    <th class="px-6 py-4">User</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm text-slate-700">
                @foreach($payments as $payment)
                    <tr>
                        <td class="px-6 py-4">#{{ $payment->booking->id }} - {{ $payment->booking->kos->nama_kos }}</td>
                        <td class="px-6 py-4">{{ $payment->booking->user->name }}</td>
                        <td class="px-6 py-4">{{ ucfirst($payment->status_pembayaran) }}</td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ asset('storage/' . $payment->bukti_pembayaran) }}" target="_blank" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-primary-300 hover:text-primary-600">Lihat</a>
                            <form action="{{ route('admin.payment.verify', $payment->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="rounded-full bg-primary-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-600">Verifikasi</button>
                            </form>
                            <form action="{{ route('admin.payment.reject', $payment->id) }}" method="POST" class="inline-block">
                                @csrf
                                <input type="hidden" name="catatan_admin" value="Pembayaran tidak valid" />
                                <button type="submit" class="rounded-full border border-rose-300 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50">Tolak</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>{{ $payments->links() }}</div>
</div>
@endsection