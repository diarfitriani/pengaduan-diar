@extends('layouts.admin')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.pengaduan.index') }}" class="text-slate-600 hover:text-slate-700 inline-flex items-center mb-3">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Kembali
    </a>
    <h2 class="text-2xl font-bold text-gray-800">Detail Pengaduan</h2>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- Main Info -->
        <div class="card">
            <div class="flex justify-between items-start mb-4">
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $pengaduan->judul_pengaduan }}</h3>
                    <div class="flex flex-wrap gap-3 text-sm text-gray-600">
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            {{ $pengaduan->jenis_sarana }}
                        </span>
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $pengaduan->tanggal_pengaduan->format('d F Y, H:i') }}
                        </span>
                    </div>
                </div>
                <span class="badge badge-{{ $pengaduan->status_color }} text-base px-4 py-2 ml-4">
                    {{ ucfirst($pengaduan->status_pengaduan) }}
                </span>
            </div>

            <div class="prose max-w-none">
                <p class="text-gray-700 leading-relaxed">{{ $pengaduan->isi_pengaduan }}</p>
            </div>
        </div>

        <!-- Photos -->
        @if($pengaduan->foto->count() > 0)
            <div class="card">
                <h4 class="font-semibold text-lg mb-4">Foto Bukti ({{ $pengaduan->foto->count() }})</h4>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($pengaduan->foto as $foto)
                        <div class="relative group">
                            <img src="{{ asset('storage/pengaduan/' . $foto->nama_file_foto) }}" 
                                 class="w-full h-48 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" 
                                 alt="Foto {{ $loop->iteration }}"
                                 onclick="window.open(this.src, '_blank')">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition rounded-lg flex items-center justify-center">
                                <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                                </svg>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Current Feedback -->
        @if($pengaduan->umpan_balik)
            <div class="card bg-blue-50 border-2 border-blue-200">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <h4 class="font-semibold text-blue-900 mb-2">Umpan Balik Saat Ini</h4>
                        <p class="text-blue-800">{{ $pengaduan->umpan_balik }}</p>
                        @if($pengaduan->admin)
                            <p class="text-sm text-blue-600 mt-2">Oleh: {{ $pengaduan->admin->username }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @endif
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
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <h4 class="font-semibold mb-4">Aksi Cepat</h4>
            <div class="space-y-2">
                <a href="{{ route('admin.pengaduan.edit', $pengaduan->id_pengaduan) }}" class="btn-primary w-full text-center">
                    Berikan Tanggapan
                </a>

                <form action="{{ route('admin.pengaduan.update-status', $pengaduan->id_pengaduan) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status" onchange="if(confirm('Ubah status?')) this.form.submit()" class="input-field text-sm">
                        <option value="">Ubah Status</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="diproses">Diproses</option>
                        <option value="selesai">Selesai</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Status Timeline -->
        <div class="card">
            <h4 class="font-semibold mb-4">Status</h4>
            <div class="space-y-3">
                <div class="flex items-center {{ $pengaduan->status_pengaduan == 'menunggu' ? 'text-yellow-600' : 'text-gray-400' }}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $pengaduan->status_pengaduan == 'menunggu' ? 'bg-yellow-100' : 'bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <span class="ml-3 font-medium">Menunggu</span>
                </div>
                <div class="flex items-center {{ $pengaduan->status_pengaduan == 'diproses' ? 'text-blue-600' : 'text-gray-400' }}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $pengaduan->status_pengaduan == 'diproses' ? 'bg-blue-100' : 'bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <span class="ml-3 font-medium">Diproses</span>
                </div>
                <div class="flex items-center {{ $pengaduan->status_pengaduan == 'selesai' ? 'text-green-600' : 'text-gray-400' }}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $pengaduan->status_pengaduan == 'selesai' ? 'bg-green-100' : 'bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <span class="ml-3 font-medium">Selesai</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection