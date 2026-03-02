<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\barang_masuk;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        // Gunakan with('barang') agar tidak n+1 query saat menampilkan nama barang
        $barangmasuk = barang_masuk::with('barang')->latest()->get();
        return view('barangmasuk.index', compact('barangmasuk'));
    }

    public function create()
    {
        $barang = Barang::all(); 
        return view('barangmasuk.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barangs,id',
            'merk'      => 'required',
            'jumlah'    => 'required|numeric|min:1',
            'tanggal_masuk_barang' => 'required|date'
        ]);

        try {
            DB::beginTransaction();

            $barang_masuk = new barang_masuk();
            $barang_masuk->id_barang = $request->id_barang;
            $barang_masuk->merk      = $request->merk;
            $barang_masuk->jumlah    = $request->jumlah;
            $barang_masuk->keterangan = $request->keterangan;
            $barang_masuk->tanggal_masuk_barang = $request->tanggal_masuk_barang;
            $barang_masuk->save();

            $barang = Barang::findOrFail($request->id_barang);
            $barang->increment('stok', $request->jumlah);

            DB::commit();
            return redirect()->route('barangmasuk.index')->with('success', 'Barang berhasil masuk!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $item = barang_masuk::with('barang')->findOrFail($id);
        return view('barangmasuk.show', compact('item'));
    }

    public function edit($id)
    {
        $barang_masuk = barang_masuk::findOrFail($id);
        $barangs = Barang::all(); 
        return view('barangmasuk.edit', compact('barang_masuk', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_barang' => 'required|exists:barangs,id',
            'merek' => 'required|string|max:255', // Nama input form
            'jumlah' => 'required|integer|min:1',
            'tanggal_masuk_barang' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $barang_masuk_lama = barang_masuk::findOrFail($id);

        try {
            DB::beginTransaction();

            // 1. Kembalikan stok lama (Revert)
            // Pastikan menggunakan kolom 'id_barang' (sesuai method store)
            $barang_lama = Barang::findOrFail($barang_masuk_lama->id_barang);
            $barang_lama->decrement('stok', $barang_masuk_lama->jumlah);

            // 2. Update data transaksi
            $barang_masuk_lama->update([
                'id_barang' => $request->id_barang,
                'merk'      => $request->merek, // Input 'merek' masuk ke kolom 'merk'
                'jumlah'    => $request->jumlah,
                'tanggal_masuk_barang' => $request->tanggal_masuk_barang,
                'keterangan' => $request->keterangan,
            ]);

            // 3. Tambahkan stok baru
            $barang_baru = Barang::findOrFail($request->id_barang);
            $barang_baru->increment('stok', $request->jumlah);

            DB::commit();
            return redirect()->route('barangmasuk.index')->with('success', 'Data berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $barangmasuk = barang_masuk::findOrFail($id);

        try {
            DB::beginTransaction();

            $barang = Barang::findOrFail($barangmasuk->id_barang);
            $barang->decrement('stok', $barangmasuk->jumlah);
            
            $barangmasuk->delete();

            DB::commit();
            return redirect()->route('barangmasuk.index')->with('success', 'Data Berhasil Dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    public function export()
{
    // 1. Ambil data barang masuk beserta relasi nama barangnya
    $data = \App\Models\Barang_Masuk::with('barang')->get();

    // 2. Tentukan nama file
    $fileName = 'riwayat_barang_masuk_' . date('Y-m-d') . '.csv';

    // 3. Header untuk browser supaya mendownload file
    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    // 4. List judul kolom di Excel nanti
    $columns = ['No', 'Nama Barang', 'Merek', 'Jumlah', 'Keterangan', 'Tanggal Masuk'];

    $callback = function() use($data, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($data as $key => $row) {
            fputcsv($file, [
                $key + 1,
                $row->barang->nama_barang ?? 'Data Dihapus',
                $row->merk,
                $row->jumlah,
                $row->keterangan ?? '-',
                \Carbon\Carbon::parse($row->tanggal_masuk_barang)->format('d-m-Y')
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}