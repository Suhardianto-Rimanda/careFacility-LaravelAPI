<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     * Admin melihat semua laporan. Pengguna lain hanya melihat laporannya sendiri.
     */
    public function index(Request $request)
    {
        // Mulai dengan query dasar
        $query = Report::with(['user:id,name', 'location:id,name_location']);

        // Jika yang login bukan Admin, hanya tampilkan laporannya sendiri
        if (Auth::user()->role !== 'Admin') {
            $query->where('id_user', Auth::id());
        }

        // Terapkan filter berdasarkan status jika ada
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Terapkan filter berdasarkan tanggal jika ada
        if ($request->has('date') && $request->date) {
            $query->whereDate('created_at', $request->date);
        }

        // Ambil hasil query yang sudah difilter, urutkan dari yang terbaru
        $reports = $query->latest()->get();

        return response()->json(['data' => $reports]);
    }

    public function getDashboardStats(Request $request)
    {
        // Otorisasi: Pastikan hanya Admin yang bisa mengakses
        if (Auth::user()->role !== 'Admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // --- 1. Data untuk Kartu KPI (Key Performance Indicator) ---
        $totalReports = Report::count();
        $pendingReports = Report::where('status', 'Pending')->count();
        // Menghitung pengguna selain Admin
        $totalUsers = User::where('role', '!=', 'Admin')->count();

        // --- 2. Data untuk Grafik Batang (Laporan 7 Hari Terakhir) ---
        $reportsLast7Days = Report::query()
            ->where('created_at', '>=', now()->subDays(6)->startOfDay()) // Mulai dari 6 hari lalu + hari ini = 7 hari
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            // Format data agar mudah digunakan di Flutter { 'YYYY-MM-DD': count }
            ->mapWithKeys(function ($item) {
                return [$item->date => $item->count];
            });

        // --- 3. Data untuk Grafik Pai (Laporan per Lokasi) ---
        $reportsByLocation = Report::query()
            ->join('locations', 'reports.id_location', '=', 'locations.id')
            ->select('locations.name_location as location', DB::raw('count(*) as count'))
            ->groupBy('locations.name_location')
            ->pluck('count', 'location');

        // --- Gabungkan semua data dalam satu respons JSON yang terstruktur ---
        $stats = [
            'kpi' => [
                'total_reports' => $totalReports,
                'pending_reports' => $pendingReports,
                'total_users' => $totalUsers,
            ],
            'reports_by_day' => $reportsLast7Days,
            'reports_by_location' => $reportsByLocation,
        ];

        return response()->json($stats);
    }

    /**
     * Store a newly created resource in storage.
     * Mahasiswa dan Dosen dapat membuat laporan.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_location' => 'required|integer|exists:locations,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', 
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reports', 'public');
        }

        $report = Report::create([
            'id_user'     => Auth::id(),
            'id_location' => $request->id_location,
            'title'       => $request->title,
            'description' => $request->description,
            'image'       => $imagePath,
            'status'      => 'Pending',
        ]);
        
        return response()->json(['message' => 'Laporan berhasil dibuat', 'data' => $report], 201);
    }

    /**
     * Display the specified resource.
     * Admin bisa lihat laporan apa saja. Pengguna hanya bisa lihat laporannya sendiri.
     */
    public function show(Report $report)
    {
        if (Auth::user()->role !== 'Admin' && $report->id_user !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $report->load(['user:id,name', 'location']);
        return response()->json(['data' => $report]);
    }

    /**
     * Update the specified resource in storage.
     * Pengguna bisa edit jika status 'Pending'. Admin bisa verifikasi/ubah status.
     */
    public function update(Request $request, Report $report)
    {
        $user = Auth::user();

        // Otorisasi: Admin atau pemilik laporan DENGAN status 'Pending'
        if ($user->role !== 'Admin' && ($report->id_user !== $user->id || $report->status !== 'Pending')) {
            return response()->json(['message' => 'Anda tidak diizinkan untuk mengubah laporan ini.'], 403);
        }

        $validatorRules = [
            'title'       => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
        ];

        // Admin bisa mengubah status
        if ($user->role === 'Admin') {
            $validatorRules['status'] = 'sometimes|required|in:Pending,Verified,Rejected';
        }

        $validator = Validator::make($request->all(), $validatorRules);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        
        // Menggunakan metode fill() dan save() agar lebih eksplisit
        $report->fill($request->only(['title', 'description']));

        // Proses update status oleh Admin
        if ($user->role === 'Admin' && $request->has('status')) {
            $report->status = $request->status;
            $report->verified_at = ($request->status === 'Verified') ? now() : null;
        }

        $report->save(); // Simpan semua perubahan ke database

        return response()->json([
            'message' => 'Laporan berhasil diperbarui', 
            'data' => $report->fresh()->load(['user:id,name', 'location:id,name_location'])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * Admin bisa hapus laporan apa saja. Pengguna hanya bisa hapus jika status 'Pending'.
     */
    public function destroy(Report $report)
    {
        $user = Auth::user();

        // Otorisasi: Admin atau pemilik laporan DENGAN status 'Pending'
        if ($user->role !== 'Admin' && ($report->id_user !== $user->id || $report->status !== 'Pending')) {
            return response()->json(['message' => 'You can only delete your own reports with a "Pending" status.'], 403);
        }

        if ($report->image) {
            Storage::disk('public')->delete($report->image);
        }
        $report->delete();

        return response()->json(['message' => 'Report deleted successfully']);
    }
}
