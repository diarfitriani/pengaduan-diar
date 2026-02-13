@extends('layouts.siswa')

@section('title', 'Riwayat Pengaduan')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Riwayat Pengaduan</h2>
        <p class="text-gray-600">Semua pengaduan yang telah Anda buat</p>
    </div>
    <a href="{{ route('siswa.pengaduan.create') }}" class="btn-primary inline-flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Buat Pengaduan
    </a>
</div>

<div class="card">
    @if($pengaduan->count() > 0)
        <div class="space-y-4">
            @foreach($pengaduan as $item)
                <div class="border rounded-lg p-5 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">{{ $item->judul_pengaduan }}</h3>
                            <p class="text-sm text-gray-500">{{ $item->jenis_sarana }} • {{ $item->tanggal_pengaduan->format('d M Y, H:i') }}</p>
                        </div>
                        <span class="badge badge-{{ $item->status_color }} ml-4">
                            {{ ucfirst($item->status_pengaduan) }}
                        </span>
                    </div>

                    <p class="text-gray-700 mb-3">{{ Str::limit($item->isi_pengaduan, 150) }}</p>

                    @if($item->foto->count() > 0)
                        <div class="flex gap-2 mb-3">
                            @foreach($item->foto->take(3) as $foto)
                                <img src="{{ asset('storage/pengaduan/' . $foto->nama_file_foto) }}" 
                                     class="w-20 h-20 object-cover rounded" 
                                     alt="Foto {{ $loop->iteration }}">
                            @endforeach
                            @if($item->foto->count() > 3)
                                <div class="w-20 h-20 bg-gray-100 rounded flex items-center justify-center text-sm text-gray-600">
                                    +{{ $item->foto->count() - 3 }}
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($item->umpan_balik)
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-3 mb-3 rounded">
                            <p class="text-sm font-medium text-blue-900 mb-1">Umpan Balik Admin:</p>
                            <p class="text-sm text-blue-800">{{ $item->umpan_balik }}</p>
                        </div>
                    @endif

                    <div class="flex gap-2">
                        <a href="{{ route('siswa.pengaduan.show', $item->id_pengaduan) }}" class="btn-primary text-sm px-4 py-2">
                            Detail
                        </a>
                        @if($item->status_pengaduan === 'menunggu')
                            <a href="{{ route('siswa.pengaduan.edit', $item->id_pengaduan) }}" class="btn-secondary text-sm px-4 py-2">
                                Edit
                            </a>
                            <form action="{{ route('siswa.pengaduan.destroy', $item->id_pengaduan) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger text-sm px-4 py-2">
                                    Hapus
                                </button>
                            </form>
                        @endif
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
            <h3 class="text-lg font-medium text-gray-800 mb-2">Belum Ada Pengaduan</h3>
            <p class="text-gray-600 mb-6">Anda belum pernah membuat pengaduan. Mulai laporkan masalah fasilitas sekolah.</p>
            <a href="{{ route('siswa.pengaduan.create') }}" class="btn-primary inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Buat Pengaduan Sekarang
            </a>
        </div>
    @endif
</div>
@endsection