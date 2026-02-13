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
        Schema::create('foto_pengaduan', function (Blueprint $table) {
            $table->id('id_foto');
            $table->unsignedBigInteger('id_pengaduan');
            $table->string('nama_file_foto', 255);
            $table->timestamp('created_at')->nullable();

            // Foreign key constraint
            $table->foreign('id_pengaduan')->references('id_pengaduan')->on('pengaduan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foto_pengaduan');
    }
};