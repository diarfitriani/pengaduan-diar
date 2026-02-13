<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::with(['siswa', 'foto', 'admin']);

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->byStatus($request->status);
        }

        if ($request->filled('jenis_sarana')) {
            $query->where('jenis_sarana', $request->jenis_sarana);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul_pengaduan', 'like', "%{$search}%")
                    ->orWhere('isi_pengaduan', 'like', "%{$search}%")
                    ->orWhereHas('siswa', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $pengaduan = $query->latest()->paginate(15);
        $jenisSaranaList = Pengaduan::distinct()->pluck('jenis_sarana');

        return view('admin.pengaduan.index', compact('pengaduan', 'jenisSaranaList'));
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with(['siswa', 'foto', 'admin'])
            ->findOrFail($id);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function edit($id)
    {
        $pengaduan = Pengaduan::with(['siswa', 'foto'])
            ->findOrFail($id);

        return view('admin.pengaduan.edit', compact('pengaduan'));
    }

    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $request->validate([
            'status_pengaduan' => 'required|in:menunggu,diproses,selesai,ditolak',
            'umpan_balik' => 'nullable|string',
        ], [
            'status_pengaduan.required' => 'Status pengaduan wajib dipilih',
            'status_pengaduan.in' => 'Status pengaduan tidak valid',
        ]);

        $admin = Auth::user();

        $pengaduan->update([
            'id_admin' => $admin->id,
            'status_pengaduan' => $request->status_pengaduan,
            'umpan_balik' => $request->umpan_balik,
        ]);

        return redirect()->route('admin.pengaduan.show', $pengaduan->id_pengaduan)
            ->with('success', 'Status pengaduan berhasil diperbarui');
    }

    public function updateStatus(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
        ]);

        $admin = Auth::user();

        $pengaduan->update([
            'id_admin' => $admin->id,
            'status_pengaduan' => $request->status,
        ]);

        return back()->with('success', 'Status berhasil diubah');
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'pengaduan_ids' => 'required|array',
            'pengaduan_ids.*' => 'exists:pengaduan,id_pengaduan',
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
        ]);

        $admin = Auth::user();

        Pengaduan::whereIn('id_pengaduan', $request->pengaduan_ids)
            ->update([
                'id_admin' => $admin->id,
                'status_pengaduan' => $request->status,
            ]);

        return back()->with('success', count($request->pengaduan_ids) . ' pengaduan berhasil diperbarui');
    }
}