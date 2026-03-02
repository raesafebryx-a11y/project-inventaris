@extends('layouts.app')

@section('title', 'Barang Masuk - Sneat Dashboard')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Transaksi /</span> Barang Masuk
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
            <h5 class="mb-0">Data Riwayat Barang Masuk</h5>
            <div class="d-flex gap-2">
                {{-- Tombol Export Excel --}}
                <a href="{{ route('barangmasuk.export') }}" class="btn btn-outline-success">
                    <i class="bx bx-file me-1"></i> Export Excel
                </a>
                
                {{-- Tombol Tambah Barang --}}
                <a href="{{ route('barangmasuk.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> Tambah Barang
                </a>
            </div>
        </div>
        
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Merek</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Tanggal Masuk</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($barangmasuk as $item)
                    <tr>
                        <td><strong>{{ $loop->iteration }}</strong></td>
                        <td>{{ $item->barang->nama_barang ?? 'Barang Tidak Ditemukan' }}</td>
                        <td>{{ $item->merk }}</td>
                        <td><span class="badge bg-label-success">{{ $item->jumlah }}</span></td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        <td>
                            <span class="text-muted small">
                                <i class="bx bx-calendar me-1"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal_masuk_barang)->format('d-m-Y') }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="{{ route('barangmasuk.show', $item->id) }}">
                                        <i class="bx bx-show me-1 text-warning"></i> Detail
                                    </a>
                                    <a class="dropdown-item" href="{{ route('barangmasuk.edit', $item->id) }}">
                                        <i class="bx bx-edit-alt me-1 text-success"></i> Edit
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <form action="{{ route('barangmasuk.destroy', $item->id) }}" method="post" onsubmit="return confirm('Data ini akan dihapus permanen. Apakah Anda yakin?')">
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
                        <td colspan="7" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <img src="{{ asset('assets/img/illustrations/empty-box.png') }}" alt="No Data" width="100" class="mb-2">
                                <p class="text-muted">Riwayat barang masuk belum tersedia.</p>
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