<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Fasilitas;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $totalKos = Kos::count();
        $totalBooking = Booking::count();
        $totalUser = User::where('role', 'user')->count();
        $totalRevenue = Booking::sum('harga_total');
        $recentBookings = Booking::with('user', 'kos')->latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalKos',
            'totalBooking',
            'totalUser',
            'totalRevenue',
            'recentBookings'
        ));
    }

    // Kos Management
    public function kosIndex()
    {
        $kosList = Kos::with('fasilitas')->latest()->paginate(10);
        return view('admin.kos.index', compact('kosList'));
    }

    public function kosCreate()
    {
        $fasilitas = Fasilitas::all();
        return view('admin.kos.create', compact('fasilitas'));
    }

    public function kosStore(Request $request)
    {
        $validated = $request->validate([
            'nama_kos' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'alamat' => ['required', 'string'],
            'kota' => ['required', 'string'],
            'provinsi' => ['required', 'string'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email'],
            'jumlah_kamar' => ['required', 'integer', 'min:1'],
            'harga_perbulan' => ['required', 'numeric', 'min:0'],
            'harga_per_tahun' => ['nullable', 'numeric', 'min:0'],
            'tipe_kos' => ['required', 'in:putra,putri,campur'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'fasilitas' => ['nullable', 'array'],
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/kos', $imageName);
            $validated['image'] = 'kos/' . $imageName;
        }

        $validated['slug'] = Str::slug($validated['nama_kos']) . '-' . Str::random(6);
        $validated['status'] = 'tersedia';

        $kos = Kos::create($validated);

        // Attach fasilitas
        if ($request->filled('fasilitas')) {
            $kos->fasilitas()->attach($request->input('fasilitas'));
        }

        return redirect()->route('admin.kos.index')->with('success', 'Kos berhasil ditambahkan');
    }

    public function kosEdit(Kos $kos)
    {
        $fasilitas = Fasilitas::all();
        $kosHasFasilitas = $kos->fasilitas()->pluck('id')->toArray();
        return view('admin.kos.edit', compact('kos', 'fasilitas', 'kosHasFasilitas'));
    }

    public function kosUpdate(Request $request, Kos $kos)
    {
        $validated = $request->validate([
            'nama_kos' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'alamat' => ['required', 'string'],
            'kota' => ['required', 'string'],
            'provinsi' => ['required', 'string'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email'],
            'jumlah_kamar' => ['required', 'integer', 'min:1'],
            'harga_perbulan' => ['required', 'numeric', 'min:0'],
            'harga_per_tahun' => ['nullable', 'numeric', 'min:0'],
            'tipe_kos' => ['required', 'in:putra,putri,campur'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'fasilitas' => ['nullable', 'array'],
            'status' => ['required', 'in:tersedia,penuh,maintenance'],
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($kos->image && Storage::exists('public/' . $kos->image)) {
                Storage::delete('public/' . $kos->image);
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/kos', $imageName);
            $validated['image'] = 'kos/' . $imageName;
        } else {
            unset($validated['image']);
        }

        $kos->update($validated);

        // Update fasilitas
        if ($request->has('fasilitas')) {
            $kos->fasilitas()->sync($request->input('fasilitas'));
        }

        return redirect()->route('admin.kos.index')->with('success', 'Kos berhasil diperbarui');
    }

    public function kosDelete(Kos $kos)
    {
        if ($kos->image && Storage::exists('public/' . $kos->image)) {
            Storage::delete('public/' . $kos->image);
        }

        $kos->fasilitas()->detach();
        $kos->delete();

        return redirect()->route('admin.kos.index')->with('success', 'Kos berhasil dihapus');
    }

    // Booking Management
    public function bookingIndex()
    {
        $bookings = Booking::with('user', 'kos', 'payment')->latest()->paginate(10);
        return view('admin.booking.index', compact('bookings'));
    }

    public function bookingDetail(Booking $booking)
    {
        $booking->load('user', 'kos', 'payment');
        return view('admin.booking.detail', compact('booking'));
    }

    public function bookingApprove(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);
        return redirect()->back()->with('success', 'Booking berhasil dikonfirmasi');
    }

    public function bookingReject(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Booking ditolak');
    }

    // Payment Management
    public function paymentIndex()
    {
        $payments = \App\Models\Payment::with('booking.user', 'booking.kos')->latest()->paginate(10);
        return view('admin.payment.index', compact('payments'));
    }

    public function paymentVerify(\App\Models\Payment $payment)
    {
        $payment->update([
            'status_pembayaran' => 'verified',
            'tanggal_verifikasi' => now()
        ]);

        // Update booking status to checked_in
        $payment->booking()->update(['status' => 'checked_in']);

        return redirect()->back()->with('success', 'Pembayaran berhasil diverifikasi');
    }

    public function paymentReject(Request $request, \App\Models\Payment $payment)
    {
        $validated = $request->validate([
            'catatan_admin' => ['required', 'string'],
        ]);

        $payment->update([
            'status_pembayaran' => 'rejected',
            'catatan_admin' => $validated['catatan_admin']
        ]);

        return redirect()->back()->with('success', 'Pembayaran ditolak');
    }

    // Fasilitas Management
    public function fasilitasIndex()
    {
        $fasilitas = Fasilitas::latest()->paginate(10);
        return view('admin.fasilitas.index', compact('fasilitas'));
    }

    public function fasilitasCreate()
    {
        return view('admin.fasilitas.create');
    }

    public function fasilitasStore(Request $request)
    {
        $validated = $request->validate([
            'nama_fasilitas' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string'],
        ]);

        Fasilitas::create($validated);

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil ditambahkan');
    }

    public function fasilitasEdit(Fasilitas $fasilitas)
    {
        return view('admin.fasilitas.edit', compact('fasilitas'));
    }

    public function fasilitasUpdate(Request $request, Fasilitas $fasilitas)
    {
        $validated = $request->validate([
            'nama_fasilitas' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string'],
        ]);

        $fasilitas->update($validated);

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil diperbarui');
    }

    public function fasilitasDelete(Fasilitas $fasilitas)
    {
        $fasilitas->delete();

        return redirect()->route('admin.fasilitas.index')->with('success', 'Fasilitas berhasil dihapus');
    }

    // User Management
    public function userIndex()
    {
        $users = User::where('role', 'user')->latest()->paginate(10);
        return view('admin.user.index', compact('users'));
    }

    public function userStatusToggle(User $user)
    {
        $user->update([
            'status' => $user->status === 'active' ? 'inactive' : 'active'
        ]);

        return redirect()->back()->with('success', 'Status user berhasil diubah');
    }
}
