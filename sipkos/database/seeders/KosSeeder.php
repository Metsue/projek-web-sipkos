<?php

namespace Database\Seeders;

use App\Models\Kos;
use Illuminate\Database\Seeder;

class KosSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            [
                'name' => 'Kos Minimalis Putra',
                'address' => 'Jl. Harmoni No. 12, Jakarta Selatan',
                'city' => 'Jakarta',
                'description' => 'Kos minimalis dengan fasilitas AC dan akses Wi-Fi cepat.',
                'price' => 1500000,
                'gender' => 'Putra',
                'facilities' => ['AC', 'Wi-Fi', 'Kamar Mandi Dalam'],
                'rules' => ['Tidak merokok', 'Dilarang membawa tamu malam hari'],
                'image' => 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1200&q=80',
                'rooms' => 12,
            ],
            [
                'name' => 'Kos Putri Nyaman',
                'address' => 'Jl. Puri Indah No. 21, Bandung',
                'city' => 'Bandung',
                'description' => 'Kos eksklusif untuk putri dengan keamanan 24 jam.',
                'price' => 1700000,
                'gender' => 'Putri',
                'facilities' => ['Keamanan 24 Jam', 'Dapur Bersama', 'Laundry'],
                'rules' => ['Wajib jaga kebersihan', 'Dilarang membawa tamu pria'],
                'image' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80',
                'rooms' => 10,
            ],
            [
                'name' => 'Kos Campur Modern',
                'address' => 'Jl. Malioboro No. 10, Yogyakarta',
                'city' => 'Yogyakarta',
                'description' => 'Kos campur dengan desain minimalis dan fasilitas lengkap.',
                'price' => 1300000,
                'gender' => 'Campur',
                'facilities' => ['Parkir Motor', 'Ruang Santai', 'Akses 24 Jam'],
                'rules' => ['Dilarang membawa minuman keras', 'Jaga ketertiban'],
                'image' => 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1200&q=80',
                'rooms' => 14,
            ],
        ];

        foreach ($entries as $item) {
            Kos::create($item);
        }
    }
}
