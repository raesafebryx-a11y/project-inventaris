<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datapeminjaman = Peminjaman::all();
        return view('peminjaman.index', compact('datapeminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::all(); 
        return view('peminjaman.create', compact('barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $datapeminjaman = new peminjaman;
            $datapeminjaman->id_barang = $request->id_barang;
            $datapeminjaman->nama_peminjaman = $request->nama_peminjaman;
            $datapeminjaman->jumlah_barang_dipinjam  = $request->jumlah_barang_dipinjam ;
            $datapeminjaman->keterangan = $request->keterangan;
            $datapeminjaman->tanggal_peminjaman = $request->tanggal_peminjaman;
            $datapeminjaman->save();

            $barang = Barang::findOrFail($request->id_barang);
            $barang->stok -= $request->jumlah_barang_dipinjam ;
            $barang->save();

            session()->flash('success', 'Data Berhasil Ditambahkan'); 
            return redirect()->route('peminjaman.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $datapeminjaman = Peminjaman::findOrFail($id);
        return view('peminjaman.show', compact('datapeminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
  public function edit($id)
{
    // JANGAN pakai ->get()
    // PAKAI findOrFail atau first()
    $datapeminjaman = Peminjaman::findOrFail($id); 
    
    $barangs = Barang::all();
    return view('peminjaman.edit', compact('datapeminjaman', 'barangs'));
}
    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    $request->validate([
        'nama_peminjaman' => 'required',
        'id_barang' => 'required|exists:barangs,id',
        'jumlah_barang_dipinjam' => 'required|numeric|min:1',
        'tanggal_peminjaman' => 'required|date',
    ]);

    $datapeminjaman = Peminjaman::findOrFail($id);

    // Balikin stok barang lama
    $barangLama = Barang::findOrFail($datapeminjaman->id_barang);
    $barangLama->stok += $datapeminjaman->jumlah_barang_dipinjam;
    $barangLama->save();

    // Update data peminjaman
    $datapeminjaman->id_barang = $request->id_barang;
    $datapeminjaman->nama_peminjaman = $request->nama_peminjaman;
    $datapeminjaman->jumlah_barang_dipinjam = $request->jumlah_barang_dipinjam;
    $datapeminjaman->tanggal_peminjaman = $request->tanggal_peminjaman;
    $datapeminjaman->keterangan = $request->keterangan;
    $datapeminjaman->save();

    // Kurangi stok barang baru
    $barangBaru = Barang::findOrFail($request->id_barang);
    $barangBaru->stok -= $request->jumlah_barang_dipinjam;
    $barangBaru->save();

    return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil diperbarui!');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $datapeminjaman = Peminjaman::findOrFail($id);

        $barang = Barang::findOrFail($datapeminjaman->id_barang);
        $barang->stok += $datapeminjaman->jumlah_barang_dipinjam ;
        $barang->save();

        $datapeminjaman->delete();

        session()->flash('success', 'Data Berhasil Dihapus');
        return redirect()->route('peminjaman.index');
    }

    public function export()
{
    $data = \App\Models\Peminjaman::with('barang')->get();
    $fileName = 'data_peminjaman_' . date('Y-m-d') . '.csv';

    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$fileName",
    ];

    $columns = ['No', 'Nama Peminjam', 'Jumlah', 'Tanggal Pinjam', 'Nama Barang'];

    $callback = function() use($data, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($data as $key => $row) {
            fputcsv($file, [
                $key + 1,
                $row->nama_peminjaman,
                $row->jumlah_barang_dipinjam,
                \Carbon\Carbon::parse($row->tanggal_peminjaman)->format('d-m-Y'),
                $row->barang->nama_barang ?? 'N/A'
            ]);
        }
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}