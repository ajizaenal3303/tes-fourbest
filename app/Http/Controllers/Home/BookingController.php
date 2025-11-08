<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use App\Models\JadwalBooking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function showBooking()
    {
        $jadwals = JadwalBooking::with('rute')->where('is_closed', false)->get();
        return view('home.booking', compact('jadwals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jadwalbooking_id' => 'required|exists:jadwalbooking,id',
            'kursi' => 'required|string',
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $filePath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

        Booking::create([
            'user_id' => auth()->id(),
            'jadwalbooking_id' => $request->jadwalbooking_id,
            'kursi' => $request->kursi,
            'bukti_pembayaran' => $filePath,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Tiket berhasil dipesan, silakan tunggu konfirmasi admin.');
    }

}
