@extends('layouts.app')

@section('title', 'Data Pengembalian | Sneat Inventory')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Transaksi /</span> Riwayat Pengembalian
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
            <h5 class="mb-0 fw-bold"><i class="bx bx-history me-2"></i>Riwayat Pengembalian Barang</h5>
            <div class="d-flex gap-2">
                {{-- Tombol Export Excel --}}
                <a href="{{ route('pengembalian.export') }}" class="btn btn-outline-success">
                    <i class="bx bx-file me-1"></i> Export Excel
                </a>

                {{-- Tombol Tambah --}}
                <a href="{{ route('pengembalian.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> Tambah Pengembalian
                </a>
            </div>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 5%">No</th>
                        <th>Nama Barang</th>
                        <th>Nama Pengembali</th>
                        <th class="text-center">Jumlah</th>
                        <th>Tanggal Kembali</th>
                        <th class="text-center" style="width: 10%">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($datapengembalian as $key => $item)
                    <tr>
                        <td class="text-center"><strong>{{ $key + 1 }}</strong></td>
                        <td><span class="fw-semibold text-primary">{{ $item->barang->nama_barang ?? 'Barang Hilang' }}</span></td>
                        <td>{{ $item->nama_pengembalian }}</td>
                        <td class="text-center">
                            <span class="badge bg-label-success fw-bold">
                                <i class="bx bx-up-arrow-alt me-1"></i>{{ $item->jumlah_barang_dikembalikan }}
                            </span>
                        </td>
                        <td>
                            <span class="text-muted small">
                                <i class="bx bx-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d/m/Y') }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded fs-4"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="{{ route('pengembalian.show', $item->id) }}">
                                        <i class="bx bx-show-alt me-1 text-info"></i> Detail
                                    </a>
                                    <a class="dropdown-item" href="{{ route('pengembalian.edit', $item->id) }}">
                                        <i class="bx bx-edit-alt me-1 text-warning"></i> Edit
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <form action="{{ route('pengembalian.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus riwayat ini? Stok barang akan dikurangi kembali.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bx bx-trash me-1"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bx bx-info-circle fs-1 d-block mb-2"></i>
                                Belum ada riwayat transaksi pengembalian.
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