<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $table = 'LOKASI';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['nama_kota', 'provinsi'];
}