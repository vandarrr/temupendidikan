<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Library;
use App\Models\School;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Dashboard administrator.
     */
    public function index(): View
    {
        // Statistik sekolah
        $totalSchools = School::count();

        $totalPublicSchools = School::where(
            'status',
            'NEGERI'
        )->count();

        $totalPrivateSchools = School::where(
            'status',
            'SWASTA'
        )->count();

        // Statistik pengguna
        $totalUsers = User::count();

        // Statistik perpustakaan
        $totalLibraries = Library::count();

        // Statistik berdasarkan jenjang pendidikan
        $schoolLevels = School::selectRaw('level, COUNT(*) as total')
            ->groupBy('level')
            ->pluck('total', 'level');

        $totalTK = $schoolLevels->get('TK', 0);
        $totalSD = $schoolLevels->get('SD', 0);
        $totalSMP = $schoolLevels->get('SMP', 0);
        $totalSMA = $schoolLevels->get('SMA', 0);
        $totalSMK = $schoolLevels->get('SMK', 0);
        $totalUniversitas = $schoolLevels->get('UNIVERSITAS', 0);

        // Sekolah terbaru
        $recentSchools = School::with([
            'city',
            'district',
            'village',
        ])
            ->latest()
            ->take(5)
            ->get();

        // Perpustakaan terbaru
        $recentLibraries = Library::latest()
            ->take(5)
            ->get();

        // Aktivitas administrator terbaru
        $recentActivities = ActivityLog::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSchools',
            'totalPublicSchools',
            'totalPrivateSchools',
            'totalUsers',
            'totalLibraries',
            'totalTK',
            'totalSD',
            'totalSMP',
            'totalSMA',
            'totalSMK',
            'totalUniversitas',
            'recentSchools',
            'recentLibraries',
            'recentActivities'
        ));
    }
}
