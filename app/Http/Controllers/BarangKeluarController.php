<?php

namespace App\Http\Controllers;

use App\Models\barang_keluar;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $barangKeluar = barang_keluar::with('barang')->latest()->get();
        return view('barangkeluar.index', compact('barangKeluar'));
    }

    public function create()
    {
        $barangs = Barang::all(); 
        return view('barangkeluar.create', compact('barangs'));
    }
    
 public function store(Request $request)
{
    $request->validate([
        'id_barang'      => 'required|exists:barangs,id',
        'jumlah'         => 'required|numeric|min:1',
        'tanggal_keluar' => 'required|date',
    ]);

    try {
        \DB::beginTransaction();

        $barang = \App\Models\Barang::findOrFail($request->id_barang);

        if ($barang->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi!')->withInput();
        }

        // Simpan ke tabel barang_keluars
        $keluar = new \App\Models\Barang_Keluar(); 
        $keluar->id_barang = $request->id_barang;
        
        // PERBAIKAN DI SINI:
        // Ganti 'merk' menjadi 'merek' sesuai kolom di database Anda
        $keluar->merek = $request->merek; 
        
        $keluar->jumlah = $request->jumlah;
        
        // Pastikan nama kolom tanggal di DB adalah 'tanggal_keluar_barang'
        $keluar->tanggal_keluar_barang = $request->tanggal_keluar;
        
        $keluar->keterangan = $request->keterangan;
        $keluar->save();

        // Potong stok
        $barang->decrement('stok', $request->jumlah);

        \DB::commit();
        return redirect()->route('barangkeluar.index')
                         ->with('success', 'Transaksi berhasil disimpan.');

    } catch (\Exception $e) {
        \DB::rollback();
        // Menampilkan pesan error asli untuk memudahkan debug
        return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
    }
}
    
    // --- FUNGSI LIHAT (SHOW) ---
     public function show($id)
{
    // Cari data berdasarkan ID, jika tidak ada munculkan 404
    $barangKeluar = \App\Models\Barang_Keluar::with('barang')->findOrFail($id);

    // Kirim variabel 'barangKeluar' (pastikan namanya persis dengan di Blade)
    return view('barangkeluar.show', compact('barangKeluar'));
}

public function edit($id)
{
    $barangKeluar = \App\Models\Barang_Keluar::findOrFail($id);
    $barangs = \App\Models\Barang::all();

    return view('barangkeluar.edit', compact('barangKeluar', 'barangs'));
}

    // --- FUNGSI UPDATE ---
   public function update(Request $request, $id)
{
    // 1. Validasi Input
    $request->validate([
        'id_barang' => 'required|exists:barangs,id',
        'jumlah'    => 'required|numeric|min:1',
        'tanggal_keluar' => 'required|date',
    ]);

    try {
        \DB::beginTransaction();

        $barangKeluar = \App\Models\Barang_Keluar::findOrFail($id);
        $barang = \App\Models\Barang::findOrFail($request->id_barang);

        // 2. Kembalikan stok lama ke master barang dulu
        $barang->increment('stok', $barangKeluar->jumlah);

        // 3. Cek apakah stok cukup untuk jumlah yang baru
        // Kita refresh data $barang untuk mendapatkan stok terbaru setelah increment
        $barang->refresh(); 
        if ($barang->stok < $request->jumlah) {
            \DB::rollback();
            return back()->with('error', 'Stok tidak mencukupi! Tersedia: ' . $barang->stok);
        }

        // 4. Update data transaksi
        $barangKeluar->update([
            'id_barang' => $request->id_barang,
            'merk'      => $request->merek, // pastikan kolom di DB sesuai (merk/merek)
            'jumlah'    => $request->jumlah,
            'tanggal_keluar_barang' => $request->tanggal_keluar,
            'keterangan' => $request->keterangan,
        ]);

        // 5. Potong stok dengan jumlah baru
        $barang->decrement('stok', $request->jumlah);

        \DB::commit();

        // 6. REDIRECT: Ini yang membuat halaman berpindah
        return redirect()->route('barangkeluar.index')->with('success', 'Data transaksi berhasil diperbarui.');

    } catch (\Exception $e) {
        \DB::rollback();
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

    // --- FUNGSI DELETE ---
   public function destroy($id)
{
    try {
        \DB::beginTransaction();

        // 1. Cari data transaksi
        $barangKeluar = \App\Models\Barang_Keluar::findOrFail($id);
        
        // 2. Cari data barang terkait
        $barang = \App\Models\Barang::findOrFail($barangKeluar->id_barang);

        // 3. Kembalikan stok (Stok sekarang + jumlah yang tadinya keluar)
        $barang->increment('stok', $barangKeluar->jumlah);

        // 4. Hapus data transaksi
        $barangKeluar->delete();

        \DB::commit();
        return redirect()->route('barang-keluar.index')->with('success', 'Transaksi berhasil dihapus dan stok telah dikembalikan.');

    } catch (\Exception $e) {
        \DB::rollback();
        return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
    }
}
public function export()
{
    // 1. Ambil data dengan relasi barang agar tidak N/A di Excel
    $barangKeluar = \App\Models\Barang_Keluar::with('barang')->get();

    // 2. Set Nama File
    $namaFile = 'laporan_barang_keluar_' . date('d-m-Y_H-i-s') . '.csv';

    // 3. Header HTTP untuk memicu download file CSV
    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$namaFile",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    // 4. Judul Kolom (Header Tabel di Excel)
    $columns = ['No', 'Nama Barang', 'Merek', 'Jumlah Keluar', 'Tanggal Keluar', 'Keterangan'];

    $callback = function() use($barangKeluar, $columns) {
        $file = fopen('php://output', 'w');
        
        // Masukkan header kolom
        fputcsv($file, $columns);

        // Masukkan data baris demi baris
        foreach ($barangKeluar as $key => $item) {
            fputcsv($file, [
                $key + 1,
                $item->barang->nama_barang ?? 'Barang Dihapus',
                $item->merek ?? '-',
                $item->jumlah,
                \Carbon\Carbon::parse($item->tanggal_keluar_barang)->format('d/m/Y'),
                $item->keterangan ?? '-'
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}