@extends('layouts.app')

@section('title', 'Detail Barang Keluar - Sneat Inventory')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Transaksi /</span> Detail Barang Keluar
    </h4>

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-transparent">
            <h5 class="mb-0">Informasi Barang Keluar</h5>
            <span class="badge bg-primary">ID Transaksi: #{{ $barangKeluar->id }}</span>
        </div>
        <div class="card-body">
            {{-- Nama Barang --}}
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label fw-bold text-muted">Nama Barang</label>
                <div class="col-sm-10">
                    <p class="form-control-plaintext fw-bold">
                        {{ $barangKeluar->barang->nama_barang ?? 'Data Barang Tidak Ditemukan' }}
                    </p>
                </div>
            </div>

            {{-- Merek --}}
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label fw-bold text-muted">Merek</label>
                <div class="col-sm-10">
                    <p class="form-control-plaintext">
                        {{-- Menangani jika kolom di DB bernama merk atau merek --}}
                        {{ $barangKeluar->merk ?? $barangKeluar->merek ?? '-' }}
                    </p>
                </div>
            </div>

            {{-- Jumlah Keluar --}}
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label fw-bold text-muted">Jumlah Keluar</label>
                <div class="col-sm-10">
                    <span class="badge bg-label-danger fs-6 px-3">
                        <i class="bx bx-export me-1"></i> {{ number_format($barangKeluar->jumlah) }} Unit
                    </span>
                </div>
            </div>

            {{-- Tanggal Keluar --}}
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label fw-bold text-muted">Tanggal Keluar</label>
                <div class="col-sm-10">
                    <p class="form-control-plaintext">
                        <i class="bx bx-calendar me-1"></i>
                        {{-- Menyesuaikan jika nama kolom di DB adalah tanggal_keluar_barang --}}
                        {{ \Carbon\Carbon::parse($barangKeluar->tanggal_keluar_barang ?? $barangKeluar->tanggal_keluar)->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>

            {{-- Keterangan --}}
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label fw-bold text-muted">Keterangan</label>
                <div class="col-sm-10">
                    <p class="form-control-plaintext text-wrap bg-light p-2 rounded" style="min-height: 50px;">
                        {{ $barangKeluar->keterangan ?: 'Tidak ada keterangan tambahan.' }}
                    </p>
                </div>
            </div>

            {{-- Waktu Input --}}
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label fw-bold text-muted">Waktu Input Sistem</label>
                <div class="col-sm-10">
                    <p class="form-control-plaintext text-muted small">
                        {{ $barangKeluar->created_at ? $barangKeluar->created_at->format('d/m/Y H:i') : '-' }}
                    </p>
                </div>
            </div>

            <hr class="my-4">

            {{-- Action Buttons --}}
            <div class="d-flex justify-content-start gap-2">
                <a href="{{ route('barangkeluar.index') }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i> Kembali
                </a>
                
                <a href="{{ route('barangkeluar.edit', $barangKeluar->id) }}" class="btn btn-warning">
                    <i class="bx bx-edit-alt me-1"></i> Edit Data
                </a>

                <form action="{{ route('barangkeluar.destroy', $barangKeluar->id) }}" method="POST" onsubmit="return confirm('Peringatan: Menghapus transaksi ini akan mengembalikan stok ke gudang. Lanjutkan?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bx bx-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection