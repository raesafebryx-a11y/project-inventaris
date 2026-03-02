@extends('layouts.app')

@section('title', 'Tambah Barang Baru')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Master Data /</span> <a href="{{ route('barang.index') }}" class="text-muted">Data Barang</a> / Tambah
    </h4>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom">
                    <h5 class="mb-0 fw-bold"><i class="bx bx-plus-circle me-1 text-primary"></i> Form Tambah Barang</h5>
                    <small class="text-muted float-end">Input stok awal barang</small>
                </div>
                <div class="card-body mt-3">
                    
                    {{-- Alert Error jika Validasi Gagal --}}
                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    {{-- Form Start --}}
                    <form action="{{ route('barang.store') }}" method="POST">
                        @csrf
                        
                        {{-- Nama Barang --}}
                        <div class="mb-3">
                            <label class="form-label" for="nama_barang">Nama Barang</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-package"></i></span>
                                <input type="text" name="nama_barang" id="nama_barang" 
                                    class="form-control @error('nama_barang') is-invalid @enderror" 
                                    placeholder="Contoh: Laptop Asus ExpertBook" 
                                    value="{{ old('nama_barang') }}" required autofocus />
                            </div>
                        </div>

                        {{-- Jumlah Stok --}}
                        <div class="mb-3">
                            <label class="form-label" for="stok">Jumlah Stok Awal</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-layer"></i></span>
                                <input type="number" name="stok" id="stok" 
                                    class="form-control @error('stok') is-invalid @enderror" 
                                    placeholder="0" value="{{ old('stok') }}" min="0" required />
                            </div>
                            <div class="form-text">Stok ini akan menjadi saldo awal di gudang.</div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="mt-4 pt-2">
                            <button type="submit" class="btn btn-primary shadow-sm px-4">
                                <i class="bx bx-save me-1"></i> Simpan Data
                            </button>
                            <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary px-4 ms-2">Batal</a>
                        </div>
                    </form>
                    {{-- Form End --}}
                </div>
            </div>
        </div>

        {{-- Tips Box --}}
        <div class="col-md-4">
            <div class="card bg-label-primary border-0 shadow-none">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-primary"><i class="bx bx-bulb"></i></span>
                        </div>
                        <h5 class="card-title text-primary mb-0 mt-1">Tips Input</h5>
                    </div>
                    <p class="card-text">
                        Gunakan nama yang spesifik untuk memudahkan pencarian barang, misalnya menyertakan tipe atau seri barang.
                    </p>
                    <hr class="my-3">
                    <p class="small mb-0 text-muted">
                        <i class="bx bx-info-circle me-1"></i> Data yang sudah disimpan dapat diedit kembali melalui tabel barang.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection