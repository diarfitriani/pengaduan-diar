<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_pengaduan' => Pengaduan::count(),
            'menunggu' => Pengaduan::byStatus('menunggu')->count(),
            'diproses' => Pengaduan::byStatus('diproses')->count(),
            'selesai' => Pengaduan::byStatus('selesai')->count(),
            'ditolak' => Pengaduan::byStatus('ditolak')->count(),
            'total_siswa' => User::where('role', 'siswa')->count(),
        ];

        $recentPengaduan = Pengaduan::with(['siswa', 'foto'])
            ->latest()
            ->take(5)
            ->get();

        $pengaduanByJenis = Pengaduan::select('jenis_sarana', DB::raw('count(*) as total'))
            ->groupBy('jenis_sarana')
            ->orderBy('total', 'desc')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPengaduan', 'pengaduanByJenis'));
    }
}