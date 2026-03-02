<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function index()
    {
        $datapengembalian = Pengembalian::all();
        return view('pengembalian.index', compact('datapengembalian'));
    }

    public function create()
    {
        $barang = Barang::all(); 
        return view('pengembalian.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $datapengembalian = new Pengembalian;
        $datapengembalian->id_barang = $request->id_barang;
        $datapengembalian->nama_pengembalian = $request->nama_pengembalian;
        $datapengembalian->jumlah_barang_dikembalikan = $request->jumlah_barang_dikembalikan;
        $datapengembalian->keterangan = $request->keterangan;
        $datapengembalian->tanggal_pengembalian = $request->tanggal_pengembalian;
        $datapengembalian->save();

        $barang = Barang::findOrFail($request->id_barang);
        $barang->stok += $request->jumlah_barang_dikembalikan;
        $barang->save();

        session()->flash('success', 'Data Berhasil Ditambahkan'); 
        return redirect()->route('pengembalian.index');
    }

    public function show(string $id)
    {
        $datapengembalian = Pengembalian::findOrFail($id);
        return view('pengembalian.show', compact('datapengembalian'));
    }

    public function edit(string $id)
    {
        $datapengembalian = Pengembalian::findOrFail($id);
        $barang = Barang::all();
        return view('pengembalian.edit', compact('datapengembalian', 'barang'));
    }

    public function update(Request $request, string $id)
    {
        $datapengembalian = Pengembalian::findOrFail($id);

        $barangLama = Barang::findOrFail($datapengembalian->id_barang);
        $barangLama->stok -= $datapengembalian->jumlah_barang_dipinjam;
        $barangLama->save();

        $datapengembalian->id_barang = $request->id_barang;
        $datapengembalian->nama_pengembalian = $request->nama_pengembalian;
        $datapengembalian->jumlah_barang_dikembalikan = $request->jumlah_barang_dikembalikan;
        $datapengembalian->keterangan = $request->keterangan;
        $datapengembalian->tanggal_pengembalian = $request->tanggal_pengembalian;
        $datapengembalian->save();

        $barangBaru = Barang::findOrFail($request->id_barang);
        $barangBaru->stok += $request->jumlah_barang_dikembalikan;
        $barangBaru->save();

        session()->flash('success', 'Data Berhasil Diedit');
        return redirect()->route('pengembalian.index');
    }

    public function destroy(string $id)
    {
        $datapengembalian = Pengembalian::findOrFail($id);

        $barang = Barang::findOrFail($datapengembalian->id_barang);
        $barang->stok += $datapengembalian->jumlah_barang_dikembalikan;
        $barang->save();

        $datapengembalian->delete();

        session()->flash('success', 'Data Berhasil Dihapus');
        return redirect()->route('pengembalian.index');
    }
    public function export()
{
    $data = \App\Models\Pengembalian::with('barang')->get();
    $fileName = 'riwayat_pengembalian_' . date('d-m-Y') . '.csv';

    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$fileName",
    ];

    $columns = ['No', 'Nama Barang', 'Nama Pengembali', 'Jumlah', 'Tanggal Kembali'];

    $callback = function() use($data, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($data as $key => $row) {
            fputcsv($file, [
                $key + 1,
                $row->barang->nama_barang ?? 'N/A',
                $row->nama_pengembalian,
                $row->jumlah_barang_dikembalikan,
                \Carbon\Carbon::parse($row->tanggal_pengembalian)->format('d-m-Y')
            ]);
        }
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}