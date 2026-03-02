@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
        <div class="card-body">
            {{-- Alert untuk pesan error --}}
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('barangkeluar.store') }}" method="POST" id="formCreate">
                @csrf
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label">Nama Barang</label>
                        <select name="id_barang" id="id_barang" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Barang --</option>
                            @foreach($barangs as $b)
                                <option value="{{ $b->id }}" data-merek="{{ $b->merk ?? $b->merek }}" data-stok="{{ $b->stok }}">
                                    {{ $b->nama_barang }} (Tersedia: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label">Merek</label>
                        <input type="text" name="merek" id="merek" class="form-control bg-light" readonly placeholder="Otomatis...">
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label">Jumlah Keluar</label>
                        <input type="number" name="jumlah" id="jumlah" class="form-control" required min="1">
                        <small id="info-stok" class="text-muted"></small>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2"></textarea>
                </div>

                <button type="submit" id="btnSimpan" class="btn btn-primary">Simpan Transaksi</button>
                <a href="{{ route('barangkeluar.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<script>
    // Logika Auto-Fill Merek dan Info Stok
    document.getElementById('id_barang').addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        const merek = option.getAttribute('data-merek');
        const stok = option.getAttribute('data-stok');

        document.getElementById('merek').value = merek || '-';
        document.getElementById('info-stok').innerText = "Maksimal stok: " + stok;
        document.getElementById('jumlah').setAttribute('max', stok);
    });
</script>
@endsection