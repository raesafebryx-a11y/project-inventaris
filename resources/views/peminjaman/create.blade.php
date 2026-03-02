@extends('layouts.app')

@section('content')
<h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Transaksi /</span> Tambah Peminjaman
</h4>

<div class="row">
    <div class="col-xl">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Form Tambah Data Peminjaman</h5>
                <small class="text-muted float-end">Pastikan stok barang mencukupi</small>
            </div>
            <div class="card-body">
                <form action="{{ route('peminjaman.store') }}" method="post">
                    @csrf   

                    <div class="mb-3">
                        <label class="form-label" for="nama_peminjaman">Nama Peminjam</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-user"></i></span>
                            <input
                                name="nama_peminjaman"
                                id="nama_peminjaman"
                                type="text"
                                class="form-control"
                                placeholder="Masukkan Nama Peminjam"
                                required
                            />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="id_barang">Pilih Barang</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-package"></i></span>
                            <select class="form-select" name="id_barang" id="id_barang" required>
                                <option value="" selected disabled>Pilih barang yang tersedia...</option>
                                @foreach ($barang as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->nama_barang }} (Stok: {{ $item->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="jumlah_barang_dipinjam">Jumlah Barang Dipinjam</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-hash"></i></span>
                            <input
                                name="jumlah_barang_dipinjam"
                                id="jumlah_barang_dipinjam"
                                type="number"
                                class="form-control"
                                placeholder="Masukkan Jumlah"
                                min="1"
                                required
                            />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="tanggal_peminjaman">Tanggal Peminjaman</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-calendar"></i></span>
                            <input
                                name="tanggal_peminjaman"
                                id="tanggal_peminjaman"
                                type="date"
                                class="form-control"
                                value="{{ date('Y-m-d') }}"
                                required
                            />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="keterangan">Keterangan</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-comment-detail"></i></span>
                            <textarea
                                name="keterangan"
                                id="keterangan"
                                class="form-control"
                                placeholder="Keterangan tambahan (opsional)"
                                rows="2"
                            ></textarea>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">Simpan Data</button>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection