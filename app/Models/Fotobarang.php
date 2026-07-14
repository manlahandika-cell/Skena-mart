<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoBarang extends Model
{
    protected $table = 'FOTO_BARANG';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['iklan_id', 'url_foto'];

    public function iklan()
    {
        return $this->belongsTo(Iklan::class, 'iklan_id', 'id');
    }
}