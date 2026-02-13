<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display siswa dashboard.
     */
    public function index()
    {
        $siswa = Auth::user();
        
        $stats = [
            'total' => Pengaduan::where('id_siswa', $siswa->id)->count(),
            'menunggu' => Pengaduan::where('id_siswa', $siswa->id)->byStatus('menunggu')->count(),
            'diproses' => Pengaduan::where('id_siswa', $siswa->id)->byStatus('diproses')->count(),
            'selesai' => Pengaduan::where('id_siswa', $siswa->id)->byStatus('selesai')->count(),
        ];

        $recentPengaduan = Pengaduan::where('id_siswa', $siswa->id)
            ->with('foto')
            ->latest()
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact('siswa', 'stats', 'recentPengaduan'));
    }
}