@extends('layouts.admin')

@section('title', 'Tanggapi Pengaduan')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.pengaduan.show', $pengaduan->id_pengaduan) }}" class="text-slate-600 hover:text-slate-700 inline-flex items-center mb-3">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Kembali
    </a>
    <h2 class="text-2xl font-bold text-gray-800">Tanggapi Pengaduan</h2>
    <p class="text-gray-600">Berikan umpan balik dan ubah status pengaduan</p>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="card">
            <form action="{{ route('admin.pengaduan.update', $pengaduan->id_pengaduan) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Quick Info -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="font-semibold text-gray-800 mb-2">{{ $pengaduan->judul_pengaduan }}</h3>
                    <p class="text-sm text-gray-600 mb-2">{{ $pengaduan->siswa->nama }} ({{ $pengaduan->siswa->nis }})</p>
                    <p class="text-sm text-gray-700">{{ Str::limit($pengaduan->isi_pengaduan, 150) }}</p>
                </div>

                <!-- Status -->
                <div class="mb-6">
                    <label for="status_pengaduan" class="label">Status Pengaduan <span class="text-red-500">*</span></label>
                    <select id="status_pengaduan" name="status_pengaduan" class="input-field @error('status_pengaduan') border-red-500 @enderror" required>
                        <option value="menunggu" {{ old('status_pengaduan', $pengaduan->status_pengaduan) == 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>
                        <option value="diproses" {{ old('status_pengaduan', $pengaduan->status_pengaduan) == 'diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>
                        <option value="selesai" {{ old('status_pengaduan', $pengaduan->status_pengaduan) == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="ditolak" {{ old('status_pengaduan', $pengaduan->status_pengaduan) == 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                    </select>
                    @error('status_pengaduan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Feedback -->
                <div class="mb-6">
                    <label for="umpan_balik" class="label">Umpan Balik</label>
                    <textarea id="umpan_balik" name="umpan_balik" rows="6"
                              class="input-field @error('umpan_balik') border-red-500 @enderror" 
                              placeholder="Berikan tanggapan atau tindak lanjut untuk siswa...">{{ old('umpan_balik', $pengaduan->umpan_balik) }}</textarea>
                    @error('umpan_balik')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Jelaskan tindakan yang telah atau akan diambil untuk menangani pengaduan ini.</p>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Tanggapan
                    </button>
                    <a href="{{ route('admin.pengaduan.show', $pengaduan->id_pengaduan) }}" class="btn-outline">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Student Info -->
        <div class="card">
            <h4 class="font-semibold mb-4">Informasi Siswa</h4>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Nama</p>
                    <p class="font-medium">{{ $pengaduan->siswa->nama }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">NIS</p>
                    <p class="font-medium">{{ $pengaduan->siswa->nis }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Jenis Sarana</p>
                    <p class="font-medium">{{ $pengaduan->jenis_sarana }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Tanggal</p>
                    <p class="font-medium">{{ $pengaduan->tanggal_pengaduan->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Photos Preview -->
        @if($pengaduan->foto->count() > 0)
            <div class="card">
                <h4 class="font-semibold mb-4">Foto ({{ $pengaduan->foto->count() }})</h4>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($pengaduan->foto->take(4) as $foto)
                        <img src="{{ asset('storage/pengaduan/' . $foto->nama_file_foto) }}" 
                             class="w-full h-20 object-cover rounded cursor-pointer hover:opacity-75"
                             onclick="window.open(this.src, '_blank')"
                             alt="Foto {{ $loop->iteration }}">
                    @endforeach
                </div>
                @if($pengaduan->foto->count() > 4)
                    <p class="text-xs text-gray-500 mt-2">+{{ $pengaduan->foto->count() - 4 }} foto lainnya</p>
                @endif
            </div>
        @endif

        <!-- Status Guide -->
        <div class="card bg-gray-50">
            <h4 class="font-semibold text-sm mb-3">Panduan Status</h4>
            <div class="space-y-2 text-xs text-gray-700">
                <p><strong>Menunggu:</strong> Pengaduan baru masuk</p>
                <p><strong>Diproses:</strong> Sedang ditindaklanjuti</p>
                <p><strong>Selesai:</strong> Masalah sudah diselesaikan</p>
                <p><strong>Ditolak:</strong> Pengaduan tidak valid/duplikat</p>
            </div>
        </div>
    </div>
</div>
@endsection