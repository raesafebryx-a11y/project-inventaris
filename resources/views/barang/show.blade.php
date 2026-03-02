@extends('layouts.app')

@section('title', 'Detail Barang - Sneat')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Master Data /</span> <a href="{{ route('barang.index') }}" class="text-muted">Data Barang</a> / Detail
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom">
                    <h5 class="mb-0 fw-bold">Informasi Produk</h5>
                    <span class="badge bg-label-primary">ID Barang: #{{ $barang->id }}</span>
                </div>
                <div class="card-body mt-4">
                    <div class="row">
                        {{-- Sisi Kiri: Data --}}
                        <div class="col-md-7">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <th class="ps-0 py-2" scope="row" style="width: 30%">Nama Barang</th>
                                        <td class="py-2">: <span class="fw-bold text-dark">{{ $barang->nama_barang }}</span></td>
                                    </tr>
                                    <tr>
                                        <th class="ps-0 py-2" scope="row">Stok Saat Ini</th>
                                        <td class="py-2">: 
                                            <span class="badge {{ $barang->stok > 10 ? 'bg-label-success' : ($barang->stok > 0 ? 'bg-label-warning' : 'bg-label-danger') }}">
                                                {{ $barang->stok }} Unit
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="ps-0 py-2" scope="row">Terakhir Update</th>
                                        <td class="py-2">: 
                                            {{-- Perbaikan: Cek jika updated_at tidak null sebelum format() --}}
                                            {{ $barang->updated_at ? $barang->updated_at->format('d M Y, H:i') : 'Belum pernah diupdate' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- Sisi Kanan: Visual --}}
                        <div class="col-md-5 text-center border-start d-flex flex-column align-items-center justify-content-center">
                            <p class="text-muted mb-3 small text-uppercase fw-bold">Preview Barang</p>
                            <div class="bg-label-secondary p-4 rounded-3 d-inline-block mb-3">
                                <i class="bx bx-package text-secondary" style="font-size: 80px;"></i>
                            </div>
                            <p class="text-muted italic small">Data ini tercatat secara otomatis dalam sistem inventaris.</p>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="mt-4 pt-3 border-top">
                        <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning shadow-sm px-4">
                            <i class="bx bx-edit-alt me-1"></i> Edit Data
                        </a>
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary px-4 ms-2">
                            <i class="bx bx-arrow-back me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection