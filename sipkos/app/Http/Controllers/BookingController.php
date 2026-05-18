<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kos;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create(Kos $kos)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        return view('booking.create', compact('kos'));
    }

    public function store(Request $request, Kos $kos)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nomor_kamar' => ['required', 'string', 'max:50'],
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'durasi' => ['required', 'in:1bulan,3bulan,6bulan,1tahun'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        // Hitung harga total berdasarkan durasi
        $durasiMap = [
            '1bulan' => 1,
            '3bulan' => 3,
            '6bulan' => 6,
            '1tahun' => 12,
        ];

        $months = $durasiMap[$validated['durasi']];
        $hargaTotal = $kos->harga_perbulan * $months;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'kos_id' => $kos->id,
            'nomor_kamar' => $validated['nomor_kamar'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'harga_total' => $hargaTotal,
            'durasi' => $validated['durasi'],
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'pending',
        ]);

        // Create payment record
        Payment::create([
            'booking_id' => $booking->id,
            'jumlah' => $hargaTotal,
            'metode_pembayaran' => 'transfer_bank',
            'status_pembayaran' => 'pending',
        ]);

        return redirect()->route('booking.payment', $booking->id)->with('success', 'Booking berhasil dibuat, silakan lakukan pembayaran');
    }

    public function paymentForm(Booking $booking)
    {
        if ($booking->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses');
        }

        $booking->load('payment', 'kos');
        return view('booking.payment', compact('booking'));
    }

    public function uploadPaymentProof(Request $request, Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses');
        }

        $validated = $request->validate([
            'bukti_pembayaran' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'metode_pembayaran' => ['required', 'in:transfer_bank,kartu_kredit,e_wallet'],
            'nomor_rekening' => ['nullable', 'string', 'max:50'],
        ]);

        $payment = $booking->payment;

        // Delete old proof if exists
        if ($payment->bukti_pembayaran && Storage::exists('public/' . $payment->bukti_pembayaran)) {
            Storage::delete('public/' . $payment->bukti_pembayaran);
        }

        // Upload new proof
        $file = $request->file('bukti_pembayaran');
        $fileName = 'payment_' . $booking->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('public/payments', $fileName);

        $payment->update([
            'bukti_pembayaran' => 'payments/' . $fileName,
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'nomor_rekening' => $validated['nomor_rekening'] ?? null,
            'status_pembayaran' => 'pending',
        ]);

        $booking->update(['status' => 'confirmed']);

        return redirect()->route('user.dashboard')->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }

    public function myBookings()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $bookings = Booking::where('user_id', auth()->id())->with('kos', 'payment')->latest()->paginate(10);

        return view('booking.my-bookings', compact('bookings'));
    }

    public function cancelBooking(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses');
        }

        if (in_array($booking->status, ['checked_in', 'checked_out', 'rejected'])) {
            return redirect()->back()->with('error', 'Booking dengan status ini tidak dapat dibatalkan');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Booking berhasil dibatalkan');
    }
}
