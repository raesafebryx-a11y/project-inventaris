@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Form Tambah Barang Masuk</h5>
        </div>
        <div class="card-body">
            {{-- Pastikan route ini sesuai dengan di web.php Anda --}}
            <form action="{{ route('barangmasuk.store') }}" method="POST">
                @csrf
                <div class="row">
                    {{-- Dropdown Barang --}}
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="id_barang">Pilih Barang</label>
                        <select class="form-select @error('id_barang') is-invalid @enderror" name="id_barang" id="id_barang" required>
                            <option value="" selected disabled>-- Pilih Barang --</option>
                            @foreach($barang as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nama_barang }} (Stok: {{ $item->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Input Merk (Sekarang Manual) --}}
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="merk">Merek</label>
                        {{-- Atribut 'readonly' dihapus agar bisa diketik --}}
                        <input type="text" class="form-control @error('merk') is-invalid @enderror" name="merk" id="merk" placeholder="Masukkan merek barang secara manual" value="{{ old('merk') }}" required>
                        @error('merk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label">Jumlah Masuk</label>
                        <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" required min="1" placeholder="0" value="{{ old('jumlah') }}">
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 col-md-6">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk_barang" class="form-control @error('tanggal_masuk_barang') is-invalid @enderror" value="{{ old('tanggal_masuk_barang', date('Y-m-d')) }}" required>
                        @error('tanggal_masuk_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan (Opsional)</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan...">{{ old('keterangan') }}</textarea>
                </div>

                <div class="mt-2">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bx bx-save me-1"></i> Simpan Data
                    </button>
                    <a href="{{ route('barangmasuk.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection