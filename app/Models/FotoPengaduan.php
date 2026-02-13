<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FotoPengaduan extends Model
{
    protected $table = 'foto_pengaduan';
    protected $primaryKey = 'id_foto';
    
    public $timestamps = false;
    
    protected $fillable = [
        'id_pengaduan',
        'nama_file_foto',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Get the pengaduan that owns the foto.
     */
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'id_pengaduan', 'id_pengaduan');
    }

    /**
     * Get the full URL of the foto.
     */
    public function getUrlAttribute()
    {
        return Storage::url('pengaduan/' . $this->nama_file_foto);
    }

    /**
     * Delete the foto file from storage when the model is deleted.
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($foto) {
            Storage::delete('pengaduan/' . $foto->nama_file_foto);
        });
    }
}