<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\FotoPengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    public function index()
    {
        $siswa = Auth::user();
        $pengaduan = Pengaduan::where('id_siswa', $siswa->id)
            ->with(['foto', 'admin'])
            ->latest()
            ->paginate(10);

        return view('siswa.pengaduan.index', compact('pengaduan'));
    }

    public function create()
    {
        $jenisSarana = [
            'Ruang Kelas',
            'Laboratorium',
            'Perpustakaan',
            'Toilet',
            'Lapangan',
            'Kantin',
            'Musholla',
            'Parkir',
            'Lainnya'
        ];

        return view('siswa.pengaduan.create', compact('jenisSarana'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_sarana' => 'required|string|max:100',
            'judul_pengaduan' => 'required|string|max:200',
            'isi_pengaduan' => 'required|string',
            'foto.*' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ], [
            'jenis_sarana.required' => 'Jenis sarana wajib dipilih',
            'judul_pengaduan.required' => 'Judul pengaduan wajib diisi',
            'isi_pengaduan.required' => 'Isi pengaduan wajib diisi',
            'foto.*.required' => 'Minimal satu foto wajib diunggah',
            'foto.*.image' => 'File harus berupa gambar',
            'foto.*.mimes' => 'Format foto harus jpeg, jpg, atau png',
            'foto.*.max' => 'Ukuran foto maksimal 2MB',
        ]);

        $siswa = Auth::user();

        $pengaduan = Pengaduan::create([
            'id_siswa' => $siswa->id,
            'jenis_sarana' => $request->jenis_sarana,
            'judul_pengaduan' => $request->judul_pengaduan,
            'isi_pengaduan' => $request->isi_pengaduan,
            'tanggal_pengaduan' => now(),
            'status_pengaduan' => 'menunggu',
        ]);

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $foto) {
                $filename = time() . '_' . Str::random(10) . '.' . $foto->getClientOriginalExtension();
                $foto->storeAs('pengaduan', $filename, 'public');

                FotoPengaduan::create([
                    'id_pengaduan' => $pengaduan->id_pengaduan,
                    'nama_file_foto' => $filename,
                    'created_at' => now(),
                ]);
            }
        }

        return redirect()->route('siswa.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim');
    }

    public function show($id)
    {
        $siswa = Auth::user();
        $pengaduan = Pengaduan::with(['foto', 'admin'])
            ->where('id_pengaduan', $id)
            ->where('id_siswa', $siswa->id)
            ->firstOrFail();

        return view('siswa.pengaduan.show', compact('pengaduan'));
    }

    public function edit($id)
    {
        $siswa = Auth::user();
        $pengaduan = Pengaduan::with('foto')
            ->where('id_pengaduan', $id)
            ->where('id_siswa', $siswa->id)
            ->where('status_pengaduan', 'menunggu')
            ->firstOrFail();

        $jenisSarana = [
            'Ruang Kelas',
            'Laboratorium',
            'Perpustakaan',
            'Toilet',
            'Lapangan',
            'Kantin',
            'Musholla',
            'Parkir',
            'Lainnya'
        ];

        return view('siswa.pengaduan.edit', compact('pengaduan', 'jenisSarana'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Auth::user();
        $pengaduan = Pengaduan::where('id_pengaduan', $id)
            ->where('id_siswa', $siswa->id)
            ->where('status_pengaduan', 'menunggu')
            ->firstOrFail();

        $request->validate([
            'jenis_sarana' => 'required|string|max:100',
            'judul_pengaduan' => 'required|string|max:200',
            'isi_pengaduan' => 'required|string',
            'foto.*' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $pengaduan->update([
            'jenis_sarana' => $request->jenis_sarana,
            'judul_pengaduan' => $request->judul_pengaduan,
            'isi_pengaduan' => $request->isi_pengaduan,
        ]);

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $foto) {
                $filename = time() . '_' . Str::random(10) . '.' . $foto->getClientOriginalExtension();
                $foto->storeAs('pengaduan', $filename, 'public');

                FotoPengaduan::create([
                    'id_pengaduan' => $pengaduan->id_pengaduan,
                    'nama_file_foto' => $filename,
                    'created_at' => now(),
                ]);
            }
        }

        return redirect()->route('siswa.pengaduan.show', $pengaduan->id_pengaduan)
            ->with('success', 'Pengaduan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $siswa = Auth::user();
        $pengaduan = Pengaduan::where('id_pengaduan', $id)
            ->where('id_siswa', $siswa->id)
            ->where('status_pengaduan', 'menunggu')
            ->firstOrFail();

        foreach ($pengaduan->foto as $foto) {
            Storage::disk('public')->delete('pengaduan/' . $foto->nama_file_foto);
            $foto->delete();
        }

        $pengaduan->delete();

        return redirect()->route('siswa.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus');
    }

    public function deletePhoto($id)
    {
        $foto = FotoPengaduan::findOrFail($id);
        $pengaduan = $foto->pengaduan;

        $siswa = Auth::user();
        if ($pengaduan->id_siswa !== $siswa->id || $pengaduan->status_pengaduan !== 'menunggu') {
            abort(403);
        }

        if ($pengaduan->foto()->count() <= 1) {
            return back()->with('error', 'Minimal satu foto harus tetap ada');
        }

        Storage::disk('public')->delete('pengaduan/' . $foto->nama_file_foto);
        $foto->delete();

        return back()->with('success', 'Foto berhasil dihapus');
    }
}