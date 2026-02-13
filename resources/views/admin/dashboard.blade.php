@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard Admin</h2>
    <p class="text-gray-600">Kelola dan monitor pengaduan siswa</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="card bg-gradient-to-br from-blue-500 to-blue-600 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm opacity-90 mb-1">Total Pengaduan</p>
                <p class="text-3xl font-bold">{{ $stats['total_pengaduan'] }}</p>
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

    <div class="card bg-gradient-to-br from-indigo-500 to-indigo-600 text-white">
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

    <div class="card bg-gradient-to-br from-red-500 to-red-600 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm opacity-90 mb-1">Ditolak</p>
                <p class="text-3xl font-bold">{{ $stats['ditolak'] }}</p>
            </div>
            <svg class="w-12 h-12 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
        </div>
    </div>

    <div class="card bg-gradient-to-br from-purple-500 to-purple-600 text-white">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm opacity-90 mb-1">Total Siswa</p>
                <p class="text-3xl font-bold">{{ $stats['total_siswa'] }}</p>
            </div>
            <svg class="w-12 h-12 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
            </svg>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- Recent Pengaduan -->
    <div class="card">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold">Pengaduan Terbaru</h3>
            <a href="{{ route('admin.pengaduan.index') }}" class="text-slate-600 hover:text-slate-700 text-sm font-medium">
                Lihat Semua →
            </a>
        </div>

        @if($recentPengaduan->count() > 0)
            <div class="space-y-3">
                @foreach($recentPengaduan as $item)
                    <div class="border rounded-lg p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800 text-sm">{{ Str::limit($item->judul_pengaduan, 40) }}</h4>
                                <p class="text-xs text-gray-500 mt-1">{{ $item->siswa->nama }} • {{ $item->tanggal_pengaduan->format('d M Y') }}</p>
                            </div>
                            <span class="badge badge-{{ $item->status_color }} text-xs ml-2">
                                {{ ucfirst($item->status_pengaduan) }}
                            </span>
                        </div>
                        <a href="{{ route('admin.pengaduan.show', $item->id_pengaduan) }}" class="text-xs text-slate-600 hover:text-slate-700">
                            Lihat Detail →
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-8">Belum ada pengaduan</p>
        @endif
    </div>

    <!-- Pengaduan by Jenis Sarana -->
    <div class="card">
        <h3 class="text-lg font-semibold mb-6">Pengaduan per Jenis Sarana</h3>
        @if($pengaduanByJenis->count() > 0)
            <div class="space-y-3">
                @foreach($pengaduanByJenis->take(8) as $item)
                    <div class="flex justify-between items-center">
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700">{{ $item->jenis_sarana }}</span>
                                <span class="text-sm font-bold text-gray-900">{{ $item->total }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($item->total / $stats['total_pengaduan']) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-8">Belum ada data</p>
        @endif
    </div>
</div>
@endsection