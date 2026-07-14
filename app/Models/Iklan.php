<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Iklan extends Model
{
    protected $table = 'IKLAN';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'kategori_id', 'lokasi_id', 'judul',
        'deskripsi', 'harga', 'kondisi', 'status_iklan', 'created_at'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function fotoBarang()
    {
        return $this->hasMany(FotoBarang::class, 'iklan_id', 'id');
    }
}