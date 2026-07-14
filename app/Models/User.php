<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'USERS';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nama_lengkap', 'email', 'password', 'no_hp', 'alamat_lengkap', 'foto_profil', 'created_at', 'role'
    ];

    protected $hidden = [
        'password',
    ];

    public function getAuthPassword()
    {
        return $this->password;
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function iklan()
    {
        return $this->hasMany(Iklan::class, 'user_id', 'id');
    }
}