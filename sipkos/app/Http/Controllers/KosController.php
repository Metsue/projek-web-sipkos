<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class KosController extends Controller
{
    public function index(Request $request)
    {
        $query = Kos::where('status', 'tersedia');

        if ($request->filled('search')) {
            $query->where(function ($subQuery) use ($request) {
                $subQuery->where('nama_kos', 'like', '%' . $request->search . '%')
                    ->orWhere('alamat', 'like', '%' . $request->search . '%')
                    ->orWhere('kota', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('city')) {
            $query->where('kota', $request->city);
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
            $radius = $request->filled('radius') ? floatval($request->radius) : 5;

            $query->selectRaw("*, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance", [$latitude, $longitude, $latitude])
                ->having('distance', '<=', $radius)
                ->orderBy('distance');
        }

        $kosList = $query->with('fasilitas')->paginate(12);
        $allKota = Kos::distinct()->pluck('kota');
        $allTipeKos = ['putra' => 'Putra', 'putri' => 'Putri', 'campur' => 'Campur'];

        return view('kos.index', compact('kosList', 'allKota', 'allTipeKos'));
    }

    public function show(Kos $kos)
    {
        $kos->load('fasilitas', 'bookings');
        $rekomendasi = Kos::where('status', 'tersedia')
            ->where('kota', $kos->kota)
            ->where('id', '!=', $kos->id)
            ->limit(3)
            ->get();

        return view('kos.show', compact('kos', 'rekomendasi'));
    }

    public function getDetailAjax(Kos $kos)
    {
        return response()->json([
            'id' => $kos->id,
            'nama_kos' => $kos->nama_kos,
            'image' => $kos->image,
            'latitude' => $kos->latitude,
            'longitude' => $kos->longitude,
            'harga_perbulan' => $kos->harga_perbulan,
            'alamat' => $kos->alamat,
        ]);
    }
}
