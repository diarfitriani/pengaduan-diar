<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================
        // ADMIN
        // =====================
        $admin1 = DB::table('admin')->insertGetId([
            'username' => 'admin',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('admin123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // =====================
        // SISWA
        // =====================
        $siswa1 = DB::table('siswa')->insertGetId([
            'nama' => 'Ahmad Fauzi',
            'nis' => '2024001',
            'email' => 'ahmad.fauzi@student.com',
            'password' => Hash::make('siswa123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $siswa2 = DB::table('siswa')->insertGetId([
            'nama' => 'Siti Nurhaliza',
            'nis' => '2024002',
            'email' => 'siti.nurhaliza@student.com',
            'password' => Hash::make('siswa123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $siswa3 = DB::table('siswa')->insertGetId([
            'nama' => 'Budi Santoso',
            'nis' => '2024003',
            'email' => 'budi.santoso@student.com',
            'password' => Hash::make('siswa123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // =====================
        // PENGADUAN
        // =====================
        DB::table('pengaduan')->insert([
            [
                'id_siswa' => $siswa1,
                'jenis_sarana' => 'Ruang Kelas',
                'judul_pengaduan' => 'Kursi Rusak di Kelas XII-A',
                'isi_pengaduan' => 'Terdapat 5 kursi yang rusak.',
                'tanggal_pengaduan' => now()->subDays(5),
                'status_pengaduan' => 'diproses',
                'umpan_balik' => 'Sedang ditangani.',
                'id_admin' => $admin1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_siswa' => $siswa2,
                'jenis_sarana' => 'Toilet',
                'judul_pengaduan' => 'Keran Rusak',
                'isi_pengaduan' => 'Air tidak keluar.',
                'tanggal_pengaduan' => now()->subDays(3),
                'status_pengaduan' => 'menunggu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_siswa' => $siswa3,
                'jenis_sarana' => 'Laboratorium',
                'judul_pengaduan' => 'AC Tidak Dingin',
                'isi_pengaduan' => 'Ruangan panas.',
                'tanggal_pengaduan' => now()->subDays(7),
                'status_pengaduan' => 'selesai',
                'umpan_balik' => 'Sudah diperbaiki.',
                'id_admin' => $admin1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->command->info('Seeder berhasil dijalankan!');
    }
}
