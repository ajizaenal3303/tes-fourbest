<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use App\Models\Pasien;
use Illuminate\Http\Request;

class KonfirmasiController extends Controller
{
    public function showKonfirmasi()
    {
        $bookings = Booking::All();
        return view('home.konfirmasi', compact('bookings'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Pasien berhasil ditambahkan!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menambahkan data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $booking = Booking::findOrFail($id);

        return response()->json([
            'status' => $booking->status,
        ]);
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $booking = Booking::findOrFail($id);

            $validated = $request->validate([
                'edit_status' => 'required|string|max:50',
            ]);

            $updateData = [
                'status' => $validated['edit_status'],
            ];

            $booking->update($updateData);
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diperbarui!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }
}
