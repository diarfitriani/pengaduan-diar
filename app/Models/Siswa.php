<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Siswa extends Authenticatable
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    
    protected $fillable = [
        'nis',
        'password',
        'nama',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Get the pengaduan for the siswa.
     */
    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'id_siswa', 'id_siswa');
    }

    /**
     * Get the username field for authentication.
     */
    public function getAuthIdentifierName()
    {
        return 'nis';
    }
}