<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kos_id',
        'tenant_name',
        'room_number',
        'start_date',
        'duration_months',
        'payment_method',
        'payment_proof_path',
        'total_price',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
    ];

    public function kos()
    {
        return $this->belongsTo(Kos::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
