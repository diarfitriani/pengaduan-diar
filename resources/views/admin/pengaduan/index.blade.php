@extends('layouts.admin')

@section('title', 'Kelola Pengaduan')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Kelola Pengaduan</h2>
    <p class="text-gray-600">Kelola dan tanggapi semua pengaduan siswa</p>
</div>

<!-- Filter -->
<div class="card mb-6">
    <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="label text-sm">Status</label>
            <select name="status" class="input-field text-sm">
                <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div>
            <label class="label text-sm">Jenis Sarana</label>
            <select name="jenis_sarana" class="input-field text-sm">
                <option value="">Semua Jenis</option>
                @foreach($jenisSaranaList as $jenis)
                    <option value="{{ $jenis }}" {{ request('jenis_sarana') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="label text-sm">Pencarian</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Judul / NIS / Nama siswa" class="input-field text-sm">
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="btn-primary text-sm px-4 py-2">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Filter
            </button>
            <a href="{{ route('admin.pengaduan.index') }}" class="btn-outline text-sm px-4 py-2">Reset</a>
        </div>
    </form>
</div>

<!-- Pengaduan List -->
<div class="card">
    @if($pengaduan->count() > 0)
        <div class="space-y-4">
            @foreach($pengaduan as $item)
                <div class="border rounded-lg p-5 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">{{ $item->judul_pengaduan }}</h3>
                            <div class="flex flex-wrap gap-3 text-sm text-gray-600">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    {{ $item->siswa->nama }} ({{ $item->siswa->nis }})
                                </span>
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    {{ $item->jenis_sarana }}
                                </span>
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $item->tanggal_pengaduan->format('d M Y') }}
                                </span>
                            </div>
                        </div>
                        <span class="badge badge-{{ $item->status_color }} text-sm px-3 py-1.5 ml-4">
                            {{ ucfirst($item->status_pengaduan) }}
                        </span>
                    </div>

                    <p class="text-gray-700 mb-3">{{ Str::limit($item->isi_pengaduan, 150) }}</p>

                    @if($item->foto->count() > 0)
                        <div class="flex gap-2 mb-3">
                            @foreach($item->foto->take(3) as $foto)
                                <img src="{{ asset('storage/pengaduan/' . $foto->nama_file_foto) }}" class="w-16 h-16 object-cover rounded" alt="Foto">
                            @endforeach
                            @if($item->foto->count() > 3)
                                <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-600">
                                    +{{ $item->foto->count() - 3 }}
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="flex gap-2">
                        <a href="{{ route('admin.pengaduan.show', $item->id_pengaduan) }}" class="btn-primary text-sm px-4 py-2">
                            Detail
                        </a>
                        <a href="{{ route('admin.pengaduan.edit', $item->id_pengaduan) }}" class="btn-secondary text-sm px-4 py-2">
                            Tanggapi
                        </a>

                        <!-- Quick Status Update -->
                        <form action="{{ route('admin.pengaduan.update-status', $item->id_pengaduan) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="if(confirm('Ubah status?')) this.form.submit()" class="text-sm border rounded px-3 py-2">
                                <option value="">Ubah Status</option>
                                <option value="menunggu" {{ $item->status_pengaduan == 'menunggu' ? 'disabled' : '' }}>Menunggu</option>
                                <option value="diproses" {{ $item->status_pengaduan == 'diproses' ? 'disabled' : '' }}>Diproses</option>
                                <option value="selesai" {{ $item->status_pengaduan == 'selesai' ? 'disabled' : '' }}>Selesai</option>
                                <option value="ditolak" {{ $item->status_pengaduan == 'ditolak' ? 'disabled' : '' }}>Ditolak</option>
                            </select>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $pengaduan->links() }}
        </div>
    @else
        <div class="text-center py-16">
            <svg class="w-20 h-20 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-800 mb-2">Tidak Ada Pengaduan</h3>
            <p class="text-gray-600">Tidak ada pengaduan yang sesuai dengan filter.</p>
        </div>
    @endif
</div>
@endsection