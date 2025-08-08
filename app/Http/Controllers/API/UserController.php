<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * Hanya Admin yang bisa melihat semua user.
     */
    public function index()
    {
        // Cek apakah pengguna adalah Admin
        if (Auth::user()->role !== 'Admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Mengambil semua user dengan relasi student dan lecturer, diurutkan dari yang terbaru
        $users = User::with(['Student', 'Lecture'])->latest()->get();
        return response()->json(['success' => true, 'data' => $users]);
    }

    /**
     * Store a newly created user in storage.
     * Fungsi ini untuk mendaftarkan user baru, diasumsikan hanya oleh Admin.
     */
    public function store(Request $request)
    {
        // Validasi data
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:users,email',
            'password'  => 'required|min:8',
            'role'      => 'required|in:Admin,Lecture,Student',
        ], [
            'name.required'     => 'Masukkan Nama Pengguna !',
            'email.required'    => 'Masukkan Email Pengguna !',
            'email.unique'      => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'password.required' => 'Isi Password Pengguna !',
            'password.min'      => 'Password minimal harus 8 karakter.',
            'role.required'     => 'Tentukan Role Pengguna !',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Silahkan Isi Bidang yang Sesuai',
                'data'    => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name'      => $request->input('name'),
            'email'     => $request->input('email'),
            'password'  => Hash::make($request->input('password')),
            'role'      => $request->input('role')
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User Berhasil Disimpan!',
            'data'    => $user
        ], 201);
    }

    /**
     * Display the specified resource.
     * Pengguna bisa melihat profilnya sendiri atau Admin bisa melihat profil siapa saja.
     */
    public function show($id)
    {
        $user = User::with(['student', 'lecturer'])->find($id);

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        // Cek otorisasi: Admin atau pemilik akun
        if (Auth::user()->role === 'Admin' || Auth::id() == $id) {
            return response()->json(['success' => true, 'data' => $user]);
        }

        return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
    }

    /**
     * Update the specified resource in storage.
     * Admin bisa update user mana saja, pengguna hanya bisa update data sendiri.
     */
    public function update(Request $request, $id)
    {
        $userToUpdate = User::find($id);

        if (!$userToUpdate) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        // Cek otorisasi: Admin atau pemilik akun
        if (Auth::user()->role !== 'Admin' && Auth::id() != $id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            // Email harus unik, tapi abaikan untuk user yang sedang diupdate
            'email'     => ['required', 'email', Rule::unique('users')->ignore($userToUpdate->id)],
            // Password bersifat opsional saat update
            'password'  => 'nullable|min:8',
            // Hanya Admin yang bisa mengubah role
            'role'      => [Rule::requiredIf(Auth::user()->role === 'Admin'), 'in:Admin,Lecture,Student'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'data'    => $validator->errors()
            ], 422);
        }

        // Update data
        $userToUpdate->name = $request->input('name');
        $userToUpdate->email = $request->input('email');

        if ($request->filled('password')) {
            $userToUpdate->password = Hash::make($request->input('password'));
        }

        if (Auth::user()->role === 'Admin' && $request->filled('role')) {
            $userToUpdate->role = $request->input('role');
        }

        $userToUpdate->save();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil diperbarui!',
            'data'    => $userToUpdate
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * Hanya Admin yang dapat menghapus user.
     */
    public function destroy($id)
    {
        // Cek otorisasi: Hanya Admin
        if (Auth::user()->role !== 'Admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $userToDelete = User::find($id);

        if (!$userToDelete) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        // Mencegah admin menghapus dirinya sendiri
        if (Auth::id() == $id) {
            return response()->json(['success' => false, 'message' => 'Anda tidak dapat menghapus akun Anda sendiri.'], 403);
        }

        $userToDelete->delete();

        return response()->json(['success' => true, 'message' => 'User berhasil dihapus!']);
    }
}
