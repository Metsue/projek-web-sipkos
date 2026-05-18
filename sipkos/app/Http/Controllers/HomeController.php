<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Fasilitas;
use App\Models\Kos;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $featuredKos = Kos::where('status', 'tersedia')->orderBy('rating', 'desc')->limit(6)->get();
        $allFasilitas = Fasilitas::all();

        return view('home', [
            'featuredKos' => $featuredKos,
            'allFasilitas' => $allFasilitas,
        ]);
    }

    public function searchKos(Request $request)
    {
        $query = Kos::query();

        if ($request->filled('search')) {
            $query->where('nama_kos', 'like', '%' . $request->search . '%')
                ->orWhere('alamat', 'like', '%' . $request->search . '%')
                ->orWhere('kota', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kota')) {
            $query->where('kota', $request->kota);
        }

        if ($request->filled('tipe_kos')) {
            $query->where('tipe_kos', $request->tipe_kos);
        }

        if ($request->filled('min_harga') && $request->filled('max_harga')) {
            $query->whereBetween('harga_perbulan', [$request->min_harga, $request->max_harga]);
        }

        if ($request->filled('latitude') && $request->filled('longitude')) {
            $latitude = $request->latitude;
            $longitude = $request->longitude;
            $radius = $request->radius ?? 5; // default 5 km
            
            // Simple distance calculation (Haversine formula)
            $query->selectRaw("*, (6371 * acos(cos(radians($latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($longitude)) + sin(radians($latitude)) * sin(radians(latitude)))) AS distance")
                ->having('distance', '<=', $radius)
                ->orderBy('distance');
        }

        $kosList = $query->where('status', 'tersedia')->paginate(12);

        return view('kos.search', compact('kosList'));
    }

    public function filterKos(Request $request)
    {
        // API endpoint untuk filter (AJAX)
        $query = Kos::query();

        if ($request->filled('search')) {
            $query->where('nama_kos', 'like', '%' . $request->search . '%')
                ->orWhere('kota', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kota')) {
            $query->where('kota', $request->kota);
        }

        if ($request->filled('min_harga') && $request->filled('max_harga')) {
            $query->whereBetween('harga_perbulan', [$request->min_harga, $request->max_harga]);
        }

        $kosList = $query->where('status', 'tersedia')->get();

        return response()->json(['data' => $kosList]);
    }

    public function getKosByDistance(Request $request)
    {
        // API endpoint untuk mendapatkan kos terdekat berdasarkan geolocation
        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $radius = $request->radius ?? 5; // dalam km
        $limit = $request->limit ?? 10;

        $kosList = Kos::selectRaw("*, (6371 * acos(cos(radians($latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($longitude)) + sin(radians($latitude)) * sin(radians(latitude)))) AS distance")
            ->where('status', 'tersedia')
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->limit($limit)
            ->get();

        return response()->json(['data' => $kosList]);
    }

    public function dashboard()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $bookings = Booking::where('user_id', auth()->id())->with('kos', 'payment')->latest()->get();

        return view('user.dashboard', compact('bookings'));
    }
}
