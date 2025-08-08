<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\ReportController;
use App\Http\Controllers\API\StudentController;
use App\Http\Controllers\API\LecturerController;
use App\Http\Controllers\API\LocationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Rute Publik untuk Login dan Register
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rute ini akan mengembalikan data pengguna yang sedang login
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    // Ambil user yang sedang terotentikasi
    $user = $request->user();
    if ($user) {
        $user->load(['student', 'lecture']);
        Log::info('User profile requested successfully.', ['user_id' => $user->id]);
        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }
    Log::warning('User profile request failed: User not found from token.');
    return response()->json(['success' => false, 'message' => 'User not found'], 404);
});

// Grup Rute yang memerlukan otentikasi
Route::middleware('auth:sanctum')->group(function () {
    
    // Rute untuk logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Rute untuk User (resource-based)
    // UserController@store sekarang khusus untuk Admin membuat user baru
    Route::apiResource('/users', UserController::class);

    // Student Profile Routes
    Route::post('/student-profile', [StudentController::class, 'store']);
    Route::put('/student-profile/{student}', [StudentController::class, 'update']);

    //  Lecture Profile Routes
    Route::post('/lecturer-profile', [LecturerController::class, 'store']);
    Route::put('/lecturer-profile/{lecturer}', [LecturerController::class, 'update']);

    // Location Routes
    Route::apiResource('/locations', LocationController::class);

    // Report Routes
    Route::post('/reports/{report}', [ReportController::class, 'update']);
    Route::apiResource('/reports', ReportController::class); 
    
    // Rute khusus Admin untuk mendapatkan semua data statistik untuk dashboard
    Route::get('/admin/dashboard-stats', [ReportController::class, 'getDashboardStats']);
    
});