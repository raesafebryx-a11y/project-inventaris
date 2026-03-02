@extends('layouts.app')

@section('title', 'Edit Peminjaman | Sneat Inventory')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="bx bx-edit-alt me-2"></i>Form Edit Peminjaman</h5>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bx bx-arrow-back me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                {{-- Form action mengarah ke route update dengan ID data --}}
                <form action="{{ route('peminjaman.update', $datapeminjaman->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        {{-- Nama Peminjam --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="nama_peminjam">Nama Peminjam</label>
                            <input type="text" name="nama_peminjam" id="nama_peminjam" class="form-control @error('nama_peminjam') is-invalid @enderror" value="{{ old('nama_peminjam', $datapeminjaman->nama_peminjam) }}" required />
                            @error('nama_peminjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Pilih Barang --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="barang_id">Barang yang Dipinjam</label>
                            <select name="barang_id" id="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $item)
                                    <option value="{{ $item->id }}" {{ old('barang_id', $datapeminjaman->barang_id) == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_barang }} (Stok: {{ $item->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Jumlah Pinjam --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="jumlah">Jumlah</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control @error('jumlah') is-invalid @enderror" min="1" value="{{ old('jumlah', $datapeminjaman->jumlah) }}" required />
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tanggal Pinjam --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="tanggal_pinjam">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control @error('tanggal_pinjam') is-invalid @enderror" value="{{ old('tanggal_pinjam', $datapeminjaman->tanggal_pinjam) }}" required />
                            @error('tanggal_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Keperluan --}}
                        <div class="col-md-12 mb-4">
                            <label class="form-label" for="keperluan">Keperluan</label>
                            <textarea name="keperluan" id="keperluan" class="form-control @error('keperluan') is-invalid @enderror" rows="3">{{ old('keperluan', $datapeminjaman->keperluan) }}</textarea>
                            @error('keperluan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i> Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection