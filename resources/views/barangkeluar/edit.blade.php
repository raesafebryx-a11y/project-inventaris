@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Transaksi Barang Keluar</h5>
            <a href="{{ route('barangkeluar.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            {{-- Notifikasi Error --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('barangkeluar.update', $barangKeluar->id) }}" method="POST">
                @csrf
                @method('PUT') 
                
                <div class="row">
                    {{-- Pilihan Barang --}}
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="id_barang">Nama Barang</label>
                        <select name="id_barang" id="id_barang" class="form-select @error('id_barang') is-invalid @enderror" required>
                            @foreach($barangs as $b)
                                <option value="{{ $b->id }}" 
                                    data-stok="{{ $b->stok }}"
                                    {{ old('id_barang', $barangKeluar->id_barang) == $b->id ? 'selected' : '' }}>
                                    {{ $b->nama_barang }} (Stok Saat Ini: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Input Merek (Sekarang Manual) --}}
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="merek">Merek</label>
                        <input type="text" name="merek" id="merek" 
                               class="form-control @error('merek') is-invalid @enderror" 
                               value="{{ old('merek', $barangKeluar->merek ?? $barangKeluar->merk) }}" 
                               placeholder="Masukkan merek secara manual..." required>
                        <small class="text-muted">Silakan ubah merek jika diperlukan.</small>
                        @error('merek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    {{-- Jumlah Keluar --}}
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="jumlah">Jumlah Keluar</label>
                        <input type="number" name="jumlah" id="jumlah" 
                               class="form-control @error('jumlah') is-invalid @enderror" 
                               value="{{ old('jumlah', $barangKeluar->jumlah) }}" required min="1">
                        @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tanggal Keluar --}}
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="tanggal_keluar">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" 
                               class="form-control @error('tanggal_keluar') is-invalid @enderror" 
                               value="{{ old('tanggal_keluar', $barangKeluar->tanggal_keluar_barang ?? $barangKeluar->tanggal_keluar) }}" required>
                        @error('tanggal_keluar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Keterangan --}}
                <div class="mb-3">
                    <label class="form-label" for="keterangan">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" class="form-control" rows="3">{{ old('keterangan', $barangKeluar->keterangan) }}</textarea>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary me-2">Simpan Perubahan</button>
                    <a href="{{ route('barangkeluar.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection