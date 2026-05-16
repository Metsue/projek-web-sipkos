<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class KosController extends Controller
{
    public function index(Request $request)
    {
        $query = Kos::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('address', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $kosList = $query->orderBy('created_at', 'desc')->paginate(9);

        return view('kos.index', compact('kosList'));
    }

    public function show(Kos $kos)
    {
        $gallery = [$kos->image, $kos->image, $kos->image];

        return view('kos.show', compact('kos', 'gallery'));
    }
}
