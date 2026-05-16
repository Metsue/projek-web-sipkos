<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kos;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $featuredKos = Kos::orderBy('created_at', 'desc')->limit(3)->get();

        return view('home', [
            'featuredKos' => $featuredKos,
        ]);
    }

    public function dashboard()
    {
        $user = auth()->user();

        $latestBookings = Booking::with('kos')->where('user_id', $user->id)->orderByDesc('created_at')->limit(4)->get();
        $totalKos = Kos::count();
        $totalRooms = Kos::sum('rooms');
        $totalBooking = Booking::count();
        $totalRevenue = Booking::sum('total_price');
        $featuredKos = Kos::orderBy('created_at', 'desc')->limit(3)->get();

        return view('dashboard', compact('latestBookings', 'totalKos', 'totalRooms', 'totalBooking', 'totalRevenue', 'featuredKos'));
    }
}
