<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function showUser()
    {
        $users = User::All();
        return view('home.tambah_user', compact('users'));
    }

    public function showPassword()
    {
        return view('home.ganti_password');
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validate([
                'username' => 'required|string|max:50',
                'name' => 'required|string|max:255',
                'email' => 'required|string|max:255',
                'role' => 'required|string|max:50',
                'password' => 'required|string|max:255',
            ]);

            if (User::where('username', $validated['username'])->exists()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Username telah terdaftar!'
                ]);
            }

            if (User::where('email', $validated['email'])->exists()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Email telah terdaftar!'
                ]);
            }

            $validated['password'] = bcrypt($validated['password']);
            User::create($validated);

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Users berhasil ditambahkan!'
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
        $user = User::findOrFail($id);

        return response()->json([
            'username' => $user->username,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'status' => $user->status,
        ]);
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($id);

            $validated = $request->validate([
                'edit_username' => 'required|string|max:255',
                'edit_name' => 'required|string|max:255',
                'edit_email' => 'required|string|max:255',
                'edit_role' => 'required|string|max:255',
                'status' => 'required|boolean',
            ]);

            $updateData = [
                'username' => $validated['edit_username'],
                'name' => $validated['edit_name'],
                'email' => $validated['edit_email'],
                'role' => $validated['edit_role'],
                'status' => $validated['status'],
            ];

            $user->update($updateData);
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

    public function gantiPassword(Request $request)
    {
        // Validasi input
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'confirmed'],
        ]);

        // Ambil user yang sedang login
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak ditemukan atau belum login.'
            ], 401);
        }

        // Cek apakah password lama sesuai
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Password lama tidak sesuai.'
            ], 422);
        }

        try {
            // Ganti password dengan yang baru (di-hash dengan bcrypt)
            $user->password = Hash::make($request->new_password);
            $user->save();

            Log::info("Password berhasil diubah oleh user: " . $user->username);

            return response()->json([
                'status' => 'success',
                'message' => 'Password berhasil diubah.'
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal mengganti password: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengganti password. Silakan coba lagi.'
            ], 500);
        }
    }
}
