<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create(Kos $kos)
    {
        $totalPrice = $kos->price * 1;

        return view('bookings.create', compact('kos', 'totalPrice'));
    }

    public function store(Request $request, Kos $kos)
    {
        $request->validate([
            'tenant_name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'string'],
            'payment_proof' => ['nullable', 'file', 'mimes:jpg,png,jpeg,pdf', 'max:5120'],
        ]);

        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $paymentProofPath = $request->file('payment_proof')->store('payments', 'public');
        }

        $totalPrice = $kos->price * $request->duration_months;
        $roomNumber = 'K-' . strtoupper(Str::random(4));

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'kos_id' => $kos->id,
            'tenant_name' => $request->tenant_name,
            'room_number' => $roomNumber,
            'start_date' => $request->start_date,
            'duration_months' => $request->duration_months,
            'payment_method' => $request->payment_method,
            'payment_proof_path' => $paymentProofPath,
            'total_price' => $totalPrice,
            'status' => 'Pending',
        ]);

        return redirect()->route('bookings.status', $booking)->with('success', 'Booking berhasil dibuat.');
    }

    public function status(Booking $booking)
    {
        $this->authorize('view', $booking);

        return view('bookings.status', compact('booking'));
    }
}
