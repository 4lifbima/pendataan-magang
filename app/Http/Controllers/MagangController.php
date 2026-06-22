<?php

namespace App\Http\Controllers;

use App\Models\Magang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MagangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Akses dibatasi. Halaman ini hanya untuk Administrator.');
        }
        $magang = Magang::with('user')->get();
        return view('magang.index', compact('magang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();

        // Mahasiswa are redirected to dashboard since form is handled directly there
        if (!$user->isAdmin()) {
            return redirect()->route('dashboard');
        }

        return view('magang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Mahasiswa can only have one magang record
        if (!$user->isAdmin()) {
            $existing = Magang::where('user_id', $user->id)->first();
            if ($existing) {
                return redirect()->route('magang.index')->with('warning', 'Anda sudah mendaftarkan data magang.');
            }
        }

        $request->validate([
            'nim_anggota_1' => 'required|string|max:50',
            'nama_anggota_1' => 'required|string|max:255',
            'nim_anggota_2' => 'nullable|string|max:50',
            'nama_anggota_2' => 'nullable|string|max:255',
            'instansi' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:100',
            'kabupaten_kota' => 'required|string|max:100',
            'rencana_aplikasi' => 'required|string',
            'durasi' => 'required|in:1.5 Bulan,4 Bulan',
        ]);

        $data = $request->all();
        // If logged in user is admin, allow manually assigning user_id or default to current
        $data['user_id'] = $user->isAdmin() ? ($request->input('user_id') ?? $user->id) : $user->id;
        $data['status_lokasi'] = 'Belum Fix';
        $data['is_verified'] = false;

        Magang::create($data);

        return redirect()->route(Auth::user()->isAdmin() ? 'magang.index' : 'dashboard')->with('success', 'Data magang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Magang $magang)
    {
        return view('magang.show', compact('magang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Magang $magang)
    {
        $user = Auth::user();

        // Authorization check
        if (!$user->isAdmin() && $user->id !== $magang->user_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit data ini.');
        }

        // Deadline check for Mahasiswa
        if (!$user->isAdmin()) {
            $deadline = '2026-07-01';
            if (now()->greaterThan($deadline)) {
                return redirect()->route('dashboard')->with('error', 'Batas waktu pengisian/pengeditan data magang (1 Juli 2026) telah lewat.');
            }
            if ($magang->is_verified) {
                return redirect()->route('dashboard')->with('error', 'Data magang Anda sudah diverifikasi oleh admin dan tidak dapat diubah.');
            }
        }

        return view('magang.edit', compact('magang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Magang $magang)
    {
        $user = Auth::user();

        // Authorization check
        if (!$user->isAdmin() && $user->id !== $magang->user_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah data ini.');
        }

        // Deadline check for Mahasiswa
        if (!$user->isAdmin()) {
            $deadline = '2026-07-01';
            if (now()->greaterThan($deadline)) {
                return redirect()->route('dashboard')->with('error', 'Batas waktu pengisian/pengeditan data magang (1 Juli 2026) telah lewat.');
            }
            if ($magang->is_verified) {
                return redirect()->route('dashboard')->with('error', 'Data magang Anda sudah diverifikasi oleh admin dan tidak dapat diubah.');
            }
        }

        $request->validate([
            'nim_anggota_1' => 'required|string|max:50',
            'nama_anggota_1' => 'required|string|max:255',
            'nim_anggota_2' => 'nullable|string|max:50',
            'nama_anggota_2' => 'nullable|string|max:255',
            'instansi' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:100',
            'kabupaten_kota' => 'required|string|max:100',
            'rencana_aplikasi' => 'required|string',
            'durasi' => 'required|in:1.5 Bulan,4 Bulan',
        ]);

        $data = $request->all();
        
        // Prevent mahasiswa from updating verification status directly through update route
        if (!$user->isAdmin()) {
            unset($data['is_verified']);
            unset($data['status_lokasi']);
            unset($data['user_id']);
        }

        $magang->update($data);

        return redirect()->route($user->isAdmin() ? 'magang.index' : 'dashboard')->with('success', 'Data magang berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Magang $magang)
    {
        // Only admin can delete
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat menghapus data magang.');
        }

        $magang->delete();

        return redirect()->route('magang.index')->with('success', 'Data magang berhasil dihapus.');
    }

    /**
     * Verify location and magang status by admin.
     */
    public function verify(Magang $magang)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat memverifikasi data.');
        }

        $magang->update([
            'is_verified' => true,
            'status_lokasi' => 'Fix'
        ]);

        return back()->with('success', 'Lokasi magang berhasil diverifikasi.');
    }

    /**
     * Update location (Kecamatan & Kabupaten/Kota) only.
     * Accessible by mahasiswa before July 1, 2026.
     */
    public function updateLokasi(Request $request, Magang $magang)
    {
        $user = Auth::user();

        // Authorization check
        if (!$user->isAdmin() && $user->id !== $magang->user_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah lokasi ini.');
        }

        // Deadline check
        $deadline = '2026-07-01';
        if (now()->greaterThan($deadline)) {
            return back()->withErrors(['msg' => 'Batas waktu pembaruan lokasi (1 Juli 2026) telah lewat.']);
        }

        if (!$user->isAdmin() && $magang->is_verified) {
            return back()->withErrors(['msg' => 'Data magang Anda sudah diverifikasi dan tidak dapat diubah.']);
        }

        $request->validate([
            'kecamatan' => 'required|string|max:100',
            'kabupaten_kota' => 'required|string|max:100',
        ]);

        $magang->update([
            'kecamatan' => $request->kecamatan,
            'kabupaten_kota' => $request->kabupaten_kota,
        ]);

        return back()->with('success', 'Lokasi berhasil diperbarui.');
    }

    /**
     * Export all data as CSV.
     */
    public function exportCsv()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $filename = 'Data_Magang_2026_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header
            fputcsv($file, [
                'No', 
                'NIM Anggota 1', 
                'Nama Anggota 1', 
                'NIM Anggota 2', 
                'Nama Anggota 2', 
                'Instansi', 
                'Kecamatan', 
                'Kabupaten/Kota', 
                'Rencana Aplikasi', 
                'Durasi', 
                'Status Lokasi', 
                'Status Verifikasi'
            ]);

            $magangs = Magang::all();
            foreach ($magangs as $index => $row) {
                fputcsv($file, [
                    $index + 1,
                    $row->nim_anggota_1,
                    $row->nama_anggota_1,
                    $row->nim_anggota_2 ?? '-',
                    $row->nama_anggota_2 ?? '-',
                    $row->instansi,
                    $row->kecamatan,
                    $row->kabupaten_kota,
                    $row->rencana_aplikasi,
                    $row->durasi,
                    $row->status_lokasi,
                    $row->is_verified ? 'Verified' : 'Belum Verified',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
