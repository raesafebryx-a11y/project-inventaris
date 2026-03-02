<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // Nama tabel (opsional, tapi bagus untuk penegasan)
    protected $table = 'barangs';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_barang',
        'stok',
    ];

    /**
     * Relasi ke model Peminjaman
     * Satu barang bisa dipinjam berkali-kali (One to Many)
     */
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'barang_id');
    }
}