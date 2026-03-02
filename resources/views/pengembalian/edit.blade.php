@extends('layouts.app')

@section('title', 'Edit Pengembalian - Sneat Inventory')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Transaksi /</span> Edit Pengembalian
    </h4>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Form Edit Pengembalian</h5>
            <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-arrow-back me-1"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <!-- Menampilkan Error jika validasi gagal -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pengembalian.update', $datapengembalian->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <!-- Pilih Barang -->
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="id_barang">Nama Barang</label>
                        <select name="id_barang" id="id_barang" class="form-select @error('id_barang') is-invalid @enderror" required>
                            <option value="" disabled>-- Pilih Barang --</option>
                            @foreach($barang as $b)
                                <option value="{{ $b->id }}" {{ (old('id_barang') ?? $datapengembalian->id_barang) == $b->id ? 'selected' : '' }}>
                                    {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nama Pengembali -->
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="nama_pengembalian">Nama Pengembali / Penerima</label>
                        <input type="text" name="nama_pengembalian" id="nama_pengembalian" 
                            class="form-control @error('nama_pengembalian') is-invalid @enderror" 
                            value="{{ old('nama_pengembalian') ?? $datapengembalian->nama_pengembalian }}" required>
                    </div>
                </div>

                <div class="row">
                    <!-- Jumlah Barang -->
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="jumlah_barang_dikembalikan">Jumlah Barang</label>
                        <input type="number" name="jumlah_barang_dikembalikan" id="jumlah_barang_dikembalikan" 
                            class="form-control @error('jumlah_barang_dikembalikan') is-invalid @enderror" 
                            min="1" value="{{ old('jumlah_barang_dikembalikan') ?? $datapengembalian->jumlah_barang_dikembalikan }}" required>
                    </div>

                    <!-- Tanggal Pengembalian -->
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="tanggal_pengembalian">Tanggal Pengembalian</label>
                        <input type="date" name="tanggal_pengembalian" id="tanggal_pengembalian" 
                            class="form-control @error('tanggal_pengembalian') is-invalid @enderror" 
                            value="{{ old('tanggal_pengembalian') ?? $datapengembalian->tanggal_pengembalian }}" required>
                    </div>
                </div>

                <!-- Keterangan -->
                <div class="mb-3">
                    <label class="form-label" for="keterangan">Keterangan Kondisi Barang</label>
                    <textarea name="keterangan" id="keterangan" class="form-control" rows="3">{{ old('keterangan') ?? $datapengembalian->keterangan }}</textarea>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bx bx-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection