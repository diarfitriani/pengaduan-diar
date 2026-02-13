<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';
    protected $primaryKey = 'id_pengaduan';
    
    protected $fillable = [
        'id_siswa',
        'id_admin',
        'jenis_sarana',
        'judul_pengaduan',
        'isi_pengaduan',
        'tanggal_pengaduan',
        'status_pengaduan',
        'umpan_balik',
    ];

    protected $casts = [
        'tanggal_pengaduan' => 'date',
    ];

    /**
     * Get the siswa (user) that owns the pengaduan.
     */
    public function siswa()
    {
        return $this->belongsTo(User::class, 'id_siswa');
    }

    /**
     * Get the admin (user) that handles the pengaduan.
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin');
    }

    /**
     * Get the foto for the pengaduan.
     */
    public function foto()
    {
        return $this->hasMany(FotoPengaduan::class, 'id_pengaduan', 'id_pengaduan');
    }

    /**
     * Scope to filter by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status_pengaduan', $status);
    }

    /**
     * Get status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status_pengaduan) {
            'menunggu' => 'yellow',
            'diproses' => 'blue',
            'selesai' => 'green',
            'ditolak' => 'red',
            default => 'gray',
        };
    }
}