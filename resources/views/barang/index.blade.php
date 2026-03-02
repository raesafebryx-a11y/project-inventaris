@extends('layouts.app')

@section('title', 'Data Barang | Sneat Inventory')

@section('content')
    {{-- Notifikasi Sukses --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bx bx-check-circle me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0"><i class="bx bx-package me-2"></i>Daftar Stok Barang</h5>
            <div class="d-flex gap-2">
                {{-- Tombol Export Excel --}}
                <a href="{{ route('barang.export') }}" class="btn btn-outline-success">
                    <i class="bx bx-file me-1"></i> Export Excel
                </a>
                
                {{-- Tombol Tambah Barang --}}
                <a href="{{ route('barang.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i> Tambah Barang
                </a>
            </div>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 5%">No</th>
                        <th style="width: 15%">Tanggal Input</th>
                        <th style="width: 25%">Nama Barang</th>
                        <th class="text-center" style="width: 20%">Stok</th>
                        <th class="text-center" style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @php $no = 1; @endphp
                    @forelse ($databarang as $data)
                    <tr>
                        <td class="text-center"><strong>{{ $no++ }}</strong></td>
                        <td>
                            <span class="text-muted small">
                                <i class="bx bx-calendar-event me-1"></i>
                                {{ $data->created_at ? $data->created_at->format('d/m/Y') : '-' }}
                            </span>
                        </td>
                        <td><span class="fw-medium text-primary">{{ $data->nama_barang }}</span></td>
                        <td class="text-center">
                            @if($data->stok <= 5)
                                <span class="badge bg-label-danger">Kritis: {{ $data->stok }}</span>
                            @elseif($data->stok <= 20)
                                <span class="badge bg-label-warning">Menipis: {{ $data->stok }}</span>
                            @else
                                <span class="badge bg-label-success">Tersedia: {{ $data->stok }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="{{ route('barang.show', $data->id) }}">
                                        <i class="bx bx-show-alt me-1 text-info"></i> Detail
                                    </a>
                                    <a class="dropdown-item" href="{{ route('barang.edit', $data->id) }}">
                                        <i class="bx bx-edit-alt me-1 text-warning"></i> Edit
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <form action="{{ route('barang.destroy', $data->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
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
                        <td colspan="5" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <i class="bx bx-archive text-muted mb-2" style="font-size: 3rem;"></i>
                                <p class="text-muted">Belum ada data barang tersedia.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection