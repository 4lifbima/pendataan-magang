<?php

namespace App\Http\Controllers;

use App\Models\Magang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the dashboard application.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            // Admin stats
            $totalRegistrations = Magang::count();
            
            // Count total students (nim_anggota_1 is always present, nim_anggota_2 is optional)
            $totalStudents = Magang::count() + Magang::whereNotNull('nim_anggota_2')->where('nim_anggota_2', '!=', '')->count();
            
            $totalVerified = Magang::where('is_verified', true)->count();
            $totalUnverified = Magang::where('is_verified', false)->count();
            
            $durasi4Bulan = Magang::where('durasi', '4 Bulan')->count();
            $durasi1_5Bulan = Magang::where('durasi', '1.5 Bulan')->count();
            
            $totalInstansi = Magang::distinct('instansi')->count('instansi');
            
            // Recent registrations
            $recentMagangs = Magang::orderBy('created_at', 'desc')->take(5)->get();

            return view('dashboard', compact(
                'totalRegistrations',
                'totalStudents',
                'totalVerified',
                'totalUnverified',
                'durasi4Bulan',
                'durasi1_5Bulan',
                'totalInstansi',
                'recentMagangs'
            ));
        } else {
            // Mahasiswa stats
            $magang = Magang::where('user_id', $user->id)->first();
            $deadline = '2026-07-01';
            $isPastDeadline = now()->greaterThan($deadline);

            return view('dashboard', compact('magang', 'deadline', 'isPastDeadline'));
        }
    }
}
