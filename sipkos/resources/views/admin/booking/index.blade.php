@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Booking</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Kelola booking</h1>
        </div>
    </div>

    <div class="overflow-x-auto rounded-[28px] border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50 text-left text-sm text-slate-500">
                <tr>
                    <th class="px-6 py-4">User</th>
                    <th class="px-6 py-4">Kos</th>
                    <th class="px-6 py-4">Total</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm text-slate-700">
                @foreach($bookings as $booking)
                    <tr>
                        <td class="px-6 py-4">{{ $booking->user->name }}</td>
                        <td class="px-6 py-4">{{ $booking->kos->nama_kos }}</td>
                        <td class="px-6 py-4">Rp{{ number_format($booking->harga_total,0,',','.') }}</td>
                        <td class="px-6 py-4">{{ ucfirst($booking->status) }}</td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('admin.booking.detail', $booking->id) }}" class="rounded-full bg-primary-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-600">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>{{ $bookings->links() }}</div>
</div>
@endsection