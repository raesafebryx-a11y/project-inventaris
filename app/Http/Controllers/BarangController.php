<?php
namespace App\Http\Controllers;
use App\Models\barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
           $databarang = barang::all();
            return view('barang.index', compact('databarang'));   
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $databarang = barang::all();
        return view('barang.create', compact('databarang'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $databarang = barang::all();
        barang::create([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'harga' => $request->harga,
        ]);
        return redirect()->route('barang.index', compact('databarang'));
    }

    /**
     * Display the specified resource.
     */
    public function show(barang $barang)
    {
        $databarang = barang::all();
        return view('barang.show', compact('barang', 'databarang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(barang $barang)
    {
        $databarang = barang::all();
        return view('barang.edit', compact('barang', 'databarang'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    $request->validate([
        'nama_barang' => 'required',
        'stok'        => 'required|numeric',
    ]);

    $barang = Barang::findOrFail($id);
    
    // HANYA update kolom yang ada di database
    $barang->update([
        'nama_barang' => $request->nama_barang,
        'stok'        => $request->stok,
    ]);

    return redirect()->route('barang.index')->with('success', 'Data berhasil diupdate');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $barang = Barang::findOrFail($id);
    $barang->delete();
    return redirect()->route('barang.index')->with('success', 'Data barang dan riwayat terkait berhasil dihapus');
}

public function export()
{
    $databarang = \App\Models\Barang::all();
    $csvFileName = 'data_barang_' . date('Y-m-d_H-i-s') . '.csv';
    
    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$csvFileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $columns = ['No', 'Nama Barang', 'Stok', 'Tanggal Input'];

    $callback = function() use($databarang, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($databarang as $key => $item) {
            fputcsv($file, [
                $key + 1,
                $item->nama_barang,
                $item->stok,
                $item->created_at ? $item->created_at->format('d-m-Y') : '-'
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}
