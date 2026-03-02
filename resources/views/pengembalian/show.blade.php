@extends('layouts.app')

@section('title', 'Detail Pengembalian - Sneat Inventory')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Transaksi /</span> Detail Pengembalian
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <h5 class="card-header d-flex justify-content-between align-items-center">
                    Informasi Pengembalian
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bx bx-arrow-back me-1"></i> Kembali
                    </a>
                </h5>
                <hr class="my-0" />
                <div class="card-body">
                    <div class="row">
                        <!-- Informasi Barang -->
                        <div class="col-sm-6 mb-4">
                            <small class="text-light fw-semibold d-block mb-2">Informasi Barang</small>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="ps-0 py-1" width="40%">Nama Barang</td>
                                    <td class="py-1">: <strong>{{ $datapengembalian->barang->nama_barang ?? 'Barang Dihapus' }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="ps-0 py-1">Kode Barang</td>
                                    <td class="py-1">: {{ $datapengembalian->barang->kode_barang ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-0 py-1">Jumlah Kembali</td>
                                    <td class="py-1">: <span class="badge bg-label-success">{{ $datapengembalian->jumlah_barang_dikembalikan }} Unit</span></td>
                                </tr>
                            </table>
                        </div>

                        <!-- Informasi Pengembali -->
                        <div class="col-sm-6 mb-4">
                            <small class="text-light fw-semibold d-block mb-2">Informasi Transaksi</small>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="ps-0 py-1" width="40%">Nama Pengembali</td>
                                    <td class="py-1">: {{ $datapengembalian->nama_pengembalian }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-0 py-1">Tanggal Kembali</td>
                                    <td class="py-1">: {{ \Carbon\Carbon::parse($datapengembalian->tanggal_pengembalian)->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-0 py-1">Waktu Input</td>
                                    <td class="py-1">: {{ $datapengembalian->created_at->format('H:i') }} WIB</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Catatan / Kondisi -->
                        <div class="col-12 mt-2">
                            <div class="bg-light p-3 rounded">
                                <small class="text-muted d-block mb-2">Keterangan Kondisi Barang:</small>
                                <p class="mb-0">
                                    {{ $datapengembalian->keterangan ?? 'Tidak ada keterangan tambahan.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="my-0" />
                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('pengembalian.edit', $datapengembalian->id) }}" class="btn btn-warning">
                        <i class="bx bx-edit-alt me-1"></i> Edit Data
                    </a>
                    <form action="{{ route('pengembalian.destroy', $datapengembalian->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bx bx-trash me-1"></i> Hapus Riwayat
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection