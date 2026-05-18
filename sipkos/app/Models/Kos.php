<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kos extends Model
{
    use HasFactory;

    protected $table = 'kos';

    protected $fillable = [
        'nama_kos',
        'slug',
        'deskripsi',
        'alamat',
        'kota',
        'provinsi',
        'latitude',
        'longitude',
        'nomor_telepon',
        'email',
        'image',
        'jumlah_kamar',
        'kamar_terisi',
        'harga_perbulan',
        'harga_per_tahun',
        'tipe_kos',
        'status',
        'rating',
    ];

    public static function booted()
    {
        static::creating(function ($kos) {
            if (empty($kos->slug)) {
                $kos->slug = Str::slug($kos->name) . '-' . Str::random(6);
            }
        });
    }
    public function getRouteKeyName()
    {
        return 'slug';
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'kos_fasilitas');
    }
}
