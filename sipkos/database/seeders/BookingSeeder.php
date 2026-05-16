<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $kos = Kos::first();

        if (! $user || ! $kos) {
            return;
        }

        Booking::create([
            'user_id' => $user->id,
            'kos_id' => $kos->id,
            'tenant_name' => $user->name,
            'room_number' => 'A-101',
            'start_date' => now()->toDateString(),
            'duration_months' => 3,
            'payment_method' => 'Transfer Bank',
            'payment_proof_path' => null,
            'total_price' => $kos->price * 3,
            'status' => 'Confirmed',
        ]);
    }
}
