<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';
    
    protected $fillable = [
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Get the pengaduan handled by the admin.
     */
    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'id_admin', 'id_admin');
    }

    /**
     * Get the username field for authentication.
     */
    public function getAuthIdentifierName()
    {
        return 'username';
    }
}