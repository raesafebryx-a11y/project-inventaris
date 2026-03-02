@extends('layouts.app')

@section('title', 'Barang Keluar - Sneat Dashboard')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Transaksi /</span> Barang Keluar
    </h4>

    {{-- Alert Success --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bx bx-check-circle me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bx bx-list-ul me-2"></i>Riwayat Barang Keluar</h5>
            <div class="d-flex gap-2">
                {{-- Tombol Export Excel --}}
                <a href="{{ route('barangkeluar.export') }}" class="btn btn-outline-success">
                    <i class="bx bx-file me-1"></i> Export Excel
                </a>
                
                {{-- Tombol Tambah Barang --}}
                <a href="{{ route('barangkeluar.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> Tambah Pengeluaran
                </a>
            </div>
        </div>
        
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 5%">No</th>
                        <th>Nama Barang</th>
                        <th>Merek</th>
                        <th class="text-center">Jumlah</th>
                        <th>Keterangan</th>
                        <th>Tanggal Keluar</th>
                        <th class="text-center" style="width: 10%">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($barangKeluar as $key => $item)
                    <tr>
                        <td class="text-center"><strong>{{ $key + 1 }}</strong></td>
                        <td>
                            <span class="fw-semibold text-primary">
                                {{ $item->barang->nama_barang ?? 'N/A' }}
                            </span>
                        </td>
                        <td>{{ $item->merek ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-label-danger fw-bold">
                                <i class="bx bx-down-arrow-alt me-1"></i>{{ $item->jumlah }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted text-wrap" style="max-width: 200px; display: block;">
                                {{ $item->keterangan ?? '-' }}
                            </small>
                        </td>
                        <td>
                            <span class="text-muted small">
                                <i class="bx bx-calendar me-1"></i>{{ \Carbon\Carbon::parse($item->tanggal_keluar_barang)->format('d/m/Y') }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded fs-4"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="{{ route('barangkeluar.show', $item->id) }}">
                                        <i class="bx bx-show-alt me-1 text-info"></i> Detail
                                    </a>
                                    <a class="dropdown-item" href="{{ route('barangkeluar.edit', $item->id) }}">
                                        <i class="bx bx-edit-alt me-1 text-warning"></i> Edit
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <form action="{{ route('barangkeluar.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Hapus data ini? Stok akan otomatis bertambah kembali.')">
                                            <i class="bx bx-trash me-1"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bx bx-info-circle fs-1 d-block mb-2"></i>
                                Belum ada riwayat transaksi barang keluar.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection