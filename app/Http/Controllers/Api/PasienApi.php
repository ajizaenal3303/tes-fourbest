<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienApi extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Pasien::select('id', 'kode_patients', 'nama');

        if (!empty($search)) {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        $pasien = $query->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data Pasien berhasil diambil',
            'data' => $pasien
        ]);
    }

}
