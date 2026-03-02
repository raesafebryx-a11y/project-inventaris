@extends('layouts.app')

@section('title', 'Edit Barang - Sneat Admin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Master Data /</span> <a href="{{ route('barang.index') }}" class="text-muted">Data Barang</a> / Edit
    </h4>

    <div class="row">
        <div class="col-xl">
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom">
                    <h5 class="mb-0 fw-bold"><i class="bx bx-edit text-warning me-1"></i> Edit Data Barang</h5>
                    <small class="text-muted">ID Barang: #{{ $barang->id }}</small>
                </div>
                <div class="card-body mt-4">
                    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Nama Barang --}}
                        <div class="mb-3">
                            <label class="form-label" for="nama_barang">Nama Barang</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-package"></i></span>
                                <input
                                    type="text"
                                    class="form-control @error('nama_barang') is-invalid @enderror"
                                    id="nama_barang"
                                    name="nama_barang"
                                    placeholder="Masukkan nama barang"
                                    value="{{ old('nama_barang', $barang->nama_barang) }}"
                                    required
                                />
                            </div>
                            @error('nama_barang')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Stok Barang --}}
                        <div class="mb-3">
                            <label class="form-label" for="stok">Stok Barang</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-repost"></i></span>
                                <input
                                    type="number"
                                    id="stok"
                                    name="stok"
                                    class="form-control @error('stok') is-invalid @enderror"
                                    placeholder="Masukkan jumlah stok"
                                    value="{{ old('stok', $barang->stok) }}"
                                    required
                                />
                            </div>
                            @error('stok')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="mt-4 pt-2">
                            <button type="submit" class="btn btn-primary shadow-sm px-4">
                                <i class="bx bx-save me-1"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary px-4 ms-2">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        {{-- Kolom Info (Opsional) --}}
        <div class="col-md-4">
            <div class="card bg-label-warning border-0 shadow-none">
                <div class="card-body">
                    <h5 class="card-title text-warning"><i class="bx bx-info-circle me-1"></i> Perhatian</h5>
                    <p class="card-text small">
                        Mengubah jumlah stok di sini akan langsung memperbarui data di gudang tanpa melalui pencatatan barang masuk/keluar. 
                        Gunakan fitur ini hanya untuk koreksi data.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection