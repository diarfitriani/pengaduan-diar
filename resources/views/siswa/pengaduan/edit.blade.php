@extends('layouts.siswa')

@section('title', 'Edit Pengaduan')

@section('content')
<div class="mb-6">
    <a href="{{ route('siswa.pengaduan.show', $pengaduan->id_pengaduan) }}" class="text-primary-600 hover:text-primary-700 inline-flex items-center mb-3">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Kembali
    </a>
    <h2 class="text-2xl font-bold text-gray-800">Edit Pengaduan</h2>
    <p class="text-gray-600">Perbarui informasi pengaduan Anda</p>
</div>

<div class="card max-w-3xl">
    <form action="{{ route('siswa.pengaduan.update', $pengaduan->id_pengaduan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label for="jenis_sarana" class="label">Jenis Sarana <span class="text-red-500">*</span></label>
            <select id="jenis_sarana" name="jenis_sarana" class="input-field @error('jenis_sarana') border-red-500 @enderror" required>
                <option value="">Pilih Jenis Sarana</option>
                @foreach($jenisSarana as $jenis)
                    <option value="{{ $jenis }}" {{ (old('jenis_sarana', $pengaduan->jenis_sarana) == $jenis) ? 'selected' : '' }}>{{ $jenis }}</option>
                @endforeach
            </select>
            @error('jenis_sarana')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="judul_pengaduan" class="label">Judul Pengaduan <span class="text-red-500">*</span></label>
            <input type="text" id="judul_pengaduan" name="judul_pengaduan" value="{{ old('judul_pengaduan', $pengaduan->judul_pengaduan) }}"
                   class="input-field @error('judul_pengaduan') border-red-500 @enderror" 
                   maxlength="200" required>
            @error('judul_pengaduan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="isi_pengaduan" class="label">Isi Pengaduan <span class="text-red-500">*</span></label>
            <textarea id="isi_pengaduan" name="isi_pengaduan" rows="6"
                      class="input-field @error('isi_pengaduan') border-red-500 @enderror" 
                      required>{{ old('isi_pengaduan', $pengaduan->isi_pengaduan) }}</textarea>
            @error('isi_pengaduan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Existing Photos -->
        <div class="mb-6">
            <label class="label">Foto Saat Ini</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($pengaduan->foto as $foto)
                    <div class="relative group">
                        <img src="{{ asset('storage/pengaduan/' . $foto->nama_file_foto) }}" class="w-full h-32 object-cover rounded-lg" alt="Foto">
                        <form action="{{ route('siswa.pengaduan.foto.delete', $foto->id_foto) }}" method="POST" class="absolute top-2 right-2" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white p-1 rounded-full hover:bg-red-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Add New Photos -->
        <div class="mb-6">
            <label for="foto" class="label">Tambah Foto Baru (Opsional)</label>
            <input type="file" id="foto" name="foto[]" multiple accept="image/jpeg,image/jpg,image/png"
                   class="input-field @error('foto.*') border-red-500 @enderror"
                   onchange="previewImages(event)">
            @error('foto.*')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            <p class="text-xs text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB per file.</p>
            
            <div id="image-preview" class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4"></div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('siswa.pengaduan.show', $pengaduan->id_pengaduan) }}" class="btn-outline">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
window.previewImages = function(event) {
    const files = event.target.files;
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';
    
    Array.from(files).forEach((file, index) => {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative';
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-32 object-cover rounded-lg" alt="Preview ${index + 1}">
                    <div class="absolute top-2 right-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">
                        ${(file.size / 1024).toFixed(0)} KB
                    </div>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        }
    });
};
</script>
@endsection