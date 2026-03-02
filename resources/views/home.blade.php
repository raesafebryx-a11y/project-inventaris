@extends('layouts.app')

@section('title', 'Dashboard - Sneat Inventory')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        {{-- Welcome Card --}}
        <div class="col-lg-12 mb-4 order-0">
            <div class="card shadow-none border border-2 border-primary">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat Datang, {{ Auth::check() ? Auth::user()->name : 'Administrator' }}! 📦</h5>
                            <p class="mb-4">
                                Saat ini terdapat <span class="fw-bold text-danger">{{ $stokSedikit ?? 0 }}</span> item dengan stok kritis. 
                                Segera lakukan penambahan barang masuk untuk menjaga ketersediaan gudang.
                            </p>
                            {{-- Link disesuaikan ke route barang.index --}}
                            <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-primary">Cek Stok Gudang</a>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}" height="140" alt="User Illustration" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistik Cards --}}
        <div class="col-lg-4 col-md-4 col-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="badge bg-label-primary p-2"><i class="bx bx-package fs-3"></i></span>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1 text-muted">Total Barang</span>
                    <h3 class="card-title mb-2">{{ number_format($totalBarang ?? 0) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="badge bg-label-success p-2"><i class="bx bx-cart-add fs-3"></i></span>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1 text-muted">Barang Masuk</span>
                    <h3 class="card-title mb-2 text-success">{{ number_format($totalBarangMasuk ?? 0) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-12 mb-4">
            <div class="card shadow-sm border-0 bg-danger">
                <div class="card-body">
                    <div class="card-title d-flex align-items-start justify-content-between">
                        <div class="avatar flex-shrink-0">
                            <span class="badge bg-white p-2 text-danger"><i class="bx bx-error fs-3"></i></span>
                        </div>
                    </div>
                    <span class="fw-semibold d-block mb-1 text-white">Stok Kritis</span>
                    <h3 class="card-title mb-2 text-white">{{ $stokSedikit ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Transaksi Terbaru --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent">
                    <h5 class="mb-0 fw-bold">Transaksi Terbaru</h5>
                    {{-- FIX: Link disesuaikan ke route barangmasuk.index --}}
                    <a href="{{ route('barangmasuk.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th class="text-center">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @forelse($recentTransactions as $trans)
                            <tr>
                                <td>
                                    <i class="bx bx-calendar me-1"></i>
                                    {{-- Pastikan nama kolom 'tanggal_masuk_barang' sesuai DB --}}
                                    {{ $trans->tanggal_masuk_barang ? \Carbon\Carbon::parse($trans->tanggal_masuk_barang)->format('d M Y') : '-' }}
                                </td>
                                <td>
                                    {{-- Relasi barang digunakan di sini --}}
                                    <span class="fw-bold">{{ $trans->barang->nama_barang ?? 'Barang Dihapus' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-label-success fw-bold">+ {{ number_format($trans->jumlah) }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    <i class="bx bx-info-circle fs-4 d-block mb-2"></i>
                                    <span class="text-muted">Tidak ada transaksi terbaru.</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection