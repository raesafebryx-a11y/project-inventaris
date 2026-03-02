@extends('layouts.app')

@section('title', 'Detail Peminjaman | Sneat Inventory')

@section('content')
<style>
    @media print {
        /* Sembunyikan sidebar, navbar, dan tombol aksi saat cetak */
        .layout-menu, .layout-navbar, .btn, .footer, .content-footer {
            display: none !important;
        }
        .layout-page {
            padding: 0 !important;
        }
        .card {
            border: none !important;
            shadow: none !important;
        }
        .container-xxl {
            padding: 0 !important;
            margin: 0 !important;
        }
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bx bx-detail me-2"></i>Detail Peminjaman Barang</h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                        <i class="bx bx-printer me-1"></i> Cetak
                    </button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i> Kembali
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-12 text-end">
                        @if($datapeminjaman->status == 'dipinjam')
                            <span class="badge bg-label-warning">
                                <i class="bx bx-time-five me-1"></i> Masih Dipinjam
                            </span>
                        @else
                            <span class="badge bg-label-success">
                                <i class="bx bx-check-circle me-1"></i> Sudah Kembali
                            </span>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td style="width: 40%" class="fw-medium text-muted text-uppercase small">Nama Peminjam</td>
                                <td style="width: 5%">:</td>
                                <td class="fw-bold">{{ $datapeminjaman->nama_peminjam }}</td>
                            </tr>
                            <tr>
                                <td class="fw-medium text-muted text-uppercase small">Instansi</td>
                                <td>:</td>
                                <td>{{ $datapeminjaman->instansi ?? 'Umum' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-medium text-muted text-uppercase small">Nama Barang</td>
                                <td>:</td>
                                <td><span class="fw-medium">{{ $datapeminjaman->barang->nama_barang ?? 'N/A' }}</span></td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td style="width: 40%" class="fw-medium text-muted text-uppercase small">Jumlah Pinjam</td>
                                <td style="width: 5%">:</td>
                                <td><span class="badge bg-label-secondary text-dark">{{ $datapeminjaman->jumlah }} unit</span></td>
                            </tr>
                            <tr>
                                <td class="fw-medium text-muted text-uppercase small">Tanggal Pinjam</td>
                                <td>:</td>
                                <td>
                                    <i class="bx bx-calendar-event me-1 text-muted"></i>
                                    {{ \Carbon\Carbon::parse($datapeminjaman->tanggal_pinjam)->format('d/m/Y') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-medium text-muted text-uppercase small">Keperluan</td>
                                <td>:</td>
                                <td>{{ $datapeminjaman->keperluan ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row mt-5 d-none d-print-flex">
                    <div class="col-6 text-center">
                        <p>Peminjam,</p>
                        <br><br><br>
                        <p class="fw-bold">({{ $datapeminjaman->nama_peminjam }})</p>
                    </div>
                    <div class="col-6 text-center">
                        <p>Petugas Gudang,</p>
                        <br><br><br>
                        <p class="fw-bold">({{ Auth::user()->name }})</p>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2 d-print-none">
                    @if($datapeminjaman->status == 'dipinjam')
                    <a href="{{ route('peminjaman.edit', $datapeminjaman->id) }}" class="btn btn-warning">
                        <i class="bx bx-edit-alt me-1"></i> Edit
                    </a>
                    
                    <form action="{{ route('peminjaman.destroy', $datapeminjaman->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bx bx-trash me-1"></i> Delete
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 