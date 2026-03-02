<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\barang_masuk; // Sesuaikan dengan nama model Anda
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data statistik
        $totalBarang = Barang::count();
        $stokSedikit = Barang::where('stok', '<', 5)->count();
        
        // Cek jika model barang_masuk ada, jika tidak set 0
        $totalbarang_masuk = class_exists('\App\Models\barang_masuk') ? \App\Models\barang_masuk::count() : 0;
        
        // Ambil transaksi terbaru
        $recentTransactions = class_exists('\App\Models\barang_masuk') 
            ? \App\Models\barang_masuk::with('barang')->latest()->take(5)->get() 
            : collect();

        return view('Dashboard.index', compact(
            'totalBarang', 
            'stokSedikit', 
            'totalbarang_masuk', 
            'recentTransactions'
        ));
    }
}