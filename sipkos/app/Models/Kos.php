<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kos extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'address',
        'city',
        'description',
        'price',
        'gender',
        'facilities',
        'rules',
        'image',
        'rooms',
    ];

    protected $casts = [
        'facilities' => 'array',
        'rules' => 'array',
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
}
