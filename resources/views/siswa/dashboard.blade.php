@extends('layouts.siswa')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
    <p class="text-gray-600">Selamat datang, {{ $siswa->nama }}</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="card bg-gradient-to-br from-blue-500 to-blue-600 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm opacity-90 mb-1">Total Pengaduan</p>
                <p class="text-3xl font-bold">{{ $stats['total'] }}</p>
            </div>
            <svg class="w-12 h-12 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
            </svg>
        </div>
    </div>

    <div class="card bg-gradient-to-br from-yellow-500 to-yellow-600 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm opacity-90 mb-1">Menunggu</p>
                <p class="text-3xl font-bold">{{ $stats['menunggu'] }}</p>
            </div>
            <svg class="w-12 h-12 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
            </svg>
        </div>
    </div>

    <div class="card bg-gradient-to-br from-blue-500 to-indigo-600 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm opacity-90 mb-1">Diproses</p>
                <p class="text-3xl font-bold">{{ $stats['diproses'] }}</p>
            </div>
            <svg class="w-12 h-12 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path>
            </svg>
        </div>
    </div>

    <div class="card bg-gradient-to-br from-green-500 to-green-600 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm opacity-90 mb-1">Selesai</p>
                <p class="text-3xl font-bold">{{ $stats['selesai'] }}</p>
            </div>
            <svg class="w-12 h-12 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
        </div>
    </div>
</div>

<!-- Recent Pengaduan -->
<div class="card">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold">Pengaduan Terbaru</h3>
        <a href="{{ route('siswa.pengaduan.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">
            Lihat Semua →
        </a>
    </div>

    @if($recentPengaduan->count() > 0)
        <div class="space-y-4">
            @foreach($recentPengaduan as $item)
                <div class="border rounded-lg p-4 hover:bg-gray-50 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-semibold text-gray-800">{{ $item->judul_pengaduan }}</h4>
                        <span class="badge badge-{{ $item->status_color }}">
                            {{ ucfirst($item->status_pengaduan) }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mb-2">{{ Str::limit($item->isi_pengaduan, 100) }}</p>
                    <div class="flex justify-between items-center text-xs text-gray-500">
                        <span>{{ $item->jenis_sarana }} • {{ $item->tanggal_pengaduan->format('d M Y') }}</span>
                        <a href="{{ route('siswa.pengaduan.show', $item->id_pengaduan) }}" class="text-primary-600 hover:text-primary-700">
                            Detail →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <p class="text-gray-500 mb-4">Belum ada pengaduan</p>
            <a href="{{ route('siswa.pengaduan.create') }}" class="btn-primary inline-block">
                Buat Pengaduan Pertama
            </a>
        </div>
    @endif
</div>

<!-- Quick Actions -->
<div class="mt-6">
    <a href="{{ route('siswa.pengaduan.create') }}" class="btn-primary inline-flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Buat Pengaduan Baru
    </a>
</div>
@endsection