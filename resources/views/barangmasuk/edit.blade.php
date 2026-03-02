@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Transaksi /</span> Edit Barang Masuk
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Form Perubahan Data</h5>
                    <small class="text-muted float-end">Pastikan stok disesuaikan dengan benar</small>
                </div>
                <div class="card-body">
                    <form action="{{ route('barangmasuk.update', $barang_masuk->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="id_barang">Nama Barang</label>
                                <select name="id_barang" id="id_barang" class="form-select @error('id_barang') is-invalid @enderror" required>
                                    <option value="">-- Pilih Barang --</option>
                                    {{-- Menggunakan $barangs agar tidak konflik dengan variabel loop --}}
                                    @foreach($barangs as $item)
                                        <option value="{{ $item->id }}" {{ $barang_masuk->barang_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama_barang }} (Stok saat ini: {{ $item->stok }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="merek">Merek</label>
                                {{-- Pastikan menggunakan 'merk' atau 'merek' sesuai database --}}
                                <input type="text" name="merek" id="merek" class="form-control @error('merek') is-invalid @enderror" 
                                    value="{{ old('merek', $barang_masuk->merk) }}" required />
                                @error('merek')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="jumlah">Jumlah Masuk</label>
                                <input type="number" name="jumlah" id="jumlah" class="form-control @error('jumlah') is-invalid @enderror" 
                                    value="{{ old('jumlah', $barang_masuk->jumlah) }}" min="1" required />
                                <small class="text-warning">*Mengubah jumlah akan otomatis menyesuaikan stok barang.</small>
                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="tanggal_masuk_barang">Tanggal Masuk</label>
                                <input type="date" name="tanggal_masuk_barang" id="tanggal_masuk_barang" class="form-control @error('tanggal_masuk_barang') is-invalid @enderror" 
                                    value="{{ old('tanggal_masuk_barang', $barang_masuk->tanggal_masuk_barang) }}" required />
                                @error('tanggal_masuk_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="keterangan">Keterangan (Opsional)</label>
                                <textarea name="keterangan" id="keterangan" class="form-control" rows="3">{{ old('keterangan', $barang_masuk->keterangan) }}</textarea>
                            </div>
                        </div>

                        <div class="mt-2 text-end">
                            <a href="{{ route('barangmasuk.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection