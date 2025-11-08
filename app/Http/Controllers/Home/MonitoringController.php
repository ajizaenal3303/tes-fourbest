<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function showMonitoring()
    {
        $bookings = Booking::with(['user', 'jadwal.rute'])
            ->where('status', 'confirmed')
            ->get();
        return view('home.monitoring', compact('bookings'));
    }
}
