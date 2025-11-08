<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Infus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SesiInfusApi extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'perawat_id' => 'required|exists:users,id',
            'waktu_pasang' => 'required|date',
            'jenis_infus' => 'required|string|max:100',
            'volume_awal' => 'required|integer|min:1',
            'target_tpm' => 'required|integer|min:1',
            'catatan' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $infus = Infus::create($validated);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Sesi infus berhasil ditambahkan.',
                'data' => $infus
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Gagal menambahkan sesi infus', ['error' => $e]);

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat menambahkan data.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
