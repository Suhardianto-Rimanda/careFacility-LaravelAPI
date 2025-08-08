<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Lecture;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LecturerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     * Membuat profil dosen setelah user mendaftar.
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'Lecture') {
             return response()->json(['message' => 'Hanya dosen yang bisa membuat profil dosen.'], 403);
        }
        
        $userId = Auth::id();

        if (Lecture::where('id_user', $userId)->exists()) {
            return response()->json(['message' => 'Profil sudah ada.'], 409);
        }

        $validator = Validator::make($request->all(), [
            'name_lecture'  => 'required|string|max:255',
            'NIDN'          => 'required|string|max:255|unique:lectures,NIDN',
            'department'    => 'required|string|max:255',
            'phone_number'  => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $lecture = Lecture::create([
            'id_user'       => $userId,
            'name_lecture'  => $request->name_lecture,
            'NIDN'          => $request->NIDN,
            'department'    => $request->department,
            'phone_number'  => $request->phone_number,
        ]);

        return response()->json(['message' => 'Profil berhasil dibuat', 'data' => $lecture], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lecture $lecture)
    {
        // Pastikan mahasiswa hanya bisa mengedit profilnya sendiri
        if ($lecture->id_user !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name_lecture' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $lecture->update($request->all());

        return response()->json(['message' => 'Lecture profile updated successfully', 'data' => $lecture]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
