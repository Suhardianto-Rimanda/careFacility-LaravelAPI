<?php

namespace App\Http\Controllers\API;

use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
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
     * Membuat profil mahasiswa setelah user mendaftar.
     */
    public function store(Request $request)
    {
        // 1. Pastikan pengguna yang login adalah 'Student'
        if (Auth::user()->role !== 'Student') {
             return response()->json(['message' => 'Hanya mahasiswa yang bisa membuat profil mahasiswa.'], 403);
        }
        
        $userId = Auth::id();

        // 2. Cek apakah user ini sudah punya profil
        if (Student::where('id_user', $userId)->exists()) {
            return response()->json(['message' => 'Profil sudah ada.'], 409); // 409 Conflict
        }

        // 3. Validasi input
        $validator = Validator::make($request->all(), [
            'name_student' => 'required|string|max:255',
            'NIM'          => 'required|string|max:255|unique:students,NIM',
            'major'        => 'required|string|max:255',
            'entry_year'   => 'required|string|max:4',
            'phone_number' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 4. Buat profil baru
        $student = Student::create([
            'id_user'      => $userId,
            'name_student' => $request->name_student,
            'NIM'          => $request->NIM,
            'major'        => $request->major,
            'entry_year'   => $request->entry_year,
            'phone_number' => $request->phone_number,
        ]);

        return response()->json(['message' => 'Profil berhasil dibuat', 'data' => $student], 201);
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
    public function update(Request $request, Student $student)
    {
        // Pastikan mahasiswa hanya bisa mengedit profilnya sendiri
        if ($student->id_user !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name_student' => 'required|string|max:255',
            'major' => 'required|string|max:255',
            'entry_year' => 'required|string|max:4',
            'phone_number' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $student->update($request->all());

        return response()->json(['message' => 'Student profile updated successfully', 'data' => $student]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
