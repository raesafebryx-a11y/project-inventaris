@extends('layouts.app')

@section('title', 'Detail Barang Masuk - Sneat Dashboard')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Transaksi /</span> Detail Barang Masuk
    </h4>

    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom">
            <h5 class="mb-0 fw-bold"><i class="bx bx-info-circle text-primary me-2"></i>Informasi Transaksi</h5>
            {{-- Menggunakan variabel $item sesuai kiriman Controller --}}
            <span class="badge bg-label-primary">ID: #BM-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</span>
        </div>
        
        <div class="card-body">
            <div class="row mt-4">
                <div class="col-md-6 border-end">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 mb-3 text-muted">No Barang</dt>
                        <dd class="col-sm-8 mb-3 fw-bold">#BM-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</dd>

                        <dt class="col-sm-4 mb-3 text-muted">Nama Barang</dt>
                        {{-- Menggunakan optional chaining atau null coalescing agar tidak error jika relasi kosong --}}
                        <dd class="col-sm-8 mb-3">{{ $item->barang->nama_barang ?? 'Barang Tidak Ditemukan' }}</dd>

                        <dt class="col-sm-4 mb-3 text-muted">Merek</dt>
                        <dd class="col-sm-8 mb-3">{{ $item->merk ?? '-' }}</dd>

                        <dt class="col-sm-4 mb-0 text-muted">Tanggal Masuk</dt>
                        <dd class="col-sm-8 mb-0">
                            <i class="bx bx-calendar me-1 text-primary"></i>
                            {{ \Carbon\Carbon::parse($item->tanggal_masuk_barang)->format('d F Y') }}
                        </dd>
                    </dl>
                </div>
                
                <div class="col-md-6 ps-md-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 mb-3 text-muted">Jumlah Masuk</dt>
                        <dd class="col-sm-8 mb-3">
                            <span class="badge bg-label-success fs-6">
                                <i class="bx bx-package me-1"></i> {{ $item->jumlah }} Unit
                            </span>
                        </dd>

                        <dt class="col-sm-4 mb-3 text-muted">Keterangan</dt>
                        <dd class="col-sm-8 mb-3 text-wrap">
                            {{ $item->keterangan ?? 'Tidak ada catatan khusus untuk transaksi ini.' }}
                        </dd>
                        
                        <dt class="col-sm-4 mb-0 text-muted">Dibuat Pada</dt>
                        <dd class="col-sm-8 mb-0 small text-muted">
                            {{ $item->created_at->format('d/m/Y H:i') }}
                        </dd>
                    </dl>
                </div>
            </div>

            <hr class="my-4 mx-n4" />
            
            <div class="d-flex justify-content-between">
                {{-- Pastikan nama route barang-masuk.index sudah benar di web.php --}}
                <a href="{{ route('barangmasuk.index') }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i> Kembali ke Daftar
                </a>
                
                <div>
                    <a href="{{ route('barangmasuk.edit', $item->id) }}" class="btn btn-primary">
                        <i class="bx bx-edit-alt me-1"></i> Edit Transaksi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection