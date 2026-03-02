<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class barang_keluar extends Model
{
    use HasFactory;

    protected $table = 'barang_keluars';

   protected $fillable = [
    'id_barang',
    'merek',
    'jumlah',
    'keterangan',
    'tanggal_keluar_barang',
];
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}