<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalBooking extends Model
{
    use HasFactory;
    protected $table = 'jadwalbooking';
    protected $fillable = ['rute_id', 'jam', 'tanggal', 'jumlah_kursi', 'is_closed'];
    protected $casts = [
        'tanggal' => 'date'
    ];
    public function rute()
    {
        return $this->belongsTo(Rute::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
