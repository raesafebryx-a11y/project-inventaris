@extends('layouts.app')

@section('title', 'Tambah Pengembalian - Sneat Inventory')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Transaksi /</span> Tambah Pengembalian
    </h4>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Form Pengembalian Barang</h5>
            <small class="text-muted float-end">Pastikan data barang benar</small>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pengembalian.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="id_barang">Nama Barang</label>
                        <select name="id_barang" id="id_barang" class="form-select @error('id_barang') is-invalid @enderror" required>
                            <option value="" disabled selected>-- Pilih Barang yang Dikembalikan --</option>
                            @foreach($barang as $b)
                                <option value="{{ $b->id }}" {{ old('id_barang') == $b->id ? 'selected' : '' }}>
                                    {{ $b->nama_barang }} (Stok Saat Ini: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="nama_pengembalian">Nama Pengembali / Penerima</label>
                        <input type="text" name="nama_pengembalian" id="nama_pengembalian" 
                            class="form-control @error('nama_pengembalian') is-invalid @enderror" 
                            placeholder="Input nama pengembali..." value="{{ old('nama_pengembalian') }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="jumlah_barang_dikembalikan">Jumlah Barang</label>
                        <input type="number" name="jumlah_barang_dikembalikan" id="jumlah_barang_dikembalikan" 
                            class="form-control @error('jumlah_barang_dikembalikan') is-invalid @enderror" 
                            placeholder="0" min="1" value="{{ old('jumlah_barang_dikembalikan') }}" required>
                    </div>

                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="tanggal_pengembalian">Tanggal Pengembalian</label>
                        <input type="date" name="tanggal_pengembalian" id="tanggal_pengembalian" 
                            class="form-control @error('tanggal_pengembalian') is-invalid @enderror" 
                            value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="keterangan">Keterangan Kondisi Barang</label>
                    <textarea name="keterangan" id="keterangan" class="form-control" rows="3" 
                        placeholder="Contoh: Barang kembali lengkap dan berfungsi baik">{{ old('keterangan') }}</textarea>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bx bx-save me-1"></i> Simpan Data
                    </button>
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection