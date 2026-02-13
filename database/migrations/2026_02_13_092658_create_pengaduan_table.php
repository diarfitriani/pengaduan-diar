<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id('id_pengaduan');
            $table->unsignedBigInteger('id_siswa');
            $table->unsignedBigInteger('id_admin')->nullable();
            $table->string('jenis_sarana', 100);
            $table->string('judul_pengaduan', 200);
            $table->text('isi_pengaduan');
            $table->date('tanggal_pengaduan');
            $table->enum('status_pengaduan', ['menunggu', 'diproses', 'selesai', 'ditolak'])->default('menunggu');
            $table->text('umpan_balik')->nullable();
            $table->timestamps();

            // Foreign key constraints to users table
            $table->foreign('id_siswa')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_admin')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};