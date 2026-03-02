@extends('layouts.app')

@section('title', 'Data Peminjaman | Sneat Inventory')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Sneat /</span> Data Peminjaman</h4>

  {{-- Alert Success --}}
  @if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bx bx-check-circle me-1"></i>
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  <div class="card shadow-sm">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h5 class="mb-0">Daftar Peminjaman</h5>
      <div class="d-flex gap-2">
        {{-- Tombol Export Excel --}}
        <a href="{{ route('peminjaman.export') }}" class="btn btn-outline-success">
          <i class="bx bx-file me-1"></i> Export Excel
        </a>

        {{-- Tombol Tambah Data --}}
        <a class="btn btn-primary" href="{{ route('peminjaman.create') }}">
          <i class="bx bx-plus me-1"></i> Tambah Data
        </a>
      </div>
    </div>

    <div class="table-responsive text-nowrap">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th class="text-center" style="width: 5%">No</th>
            <th>Nama Peminjam</th>
            <th class="text-center">Jumlah Barang</th>
            <th>Tanggal Peminjaman</th>
            <th>Nama Barang</th>
            <th class="text-center" style="width: 10%">Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @php $no = 1; @endphp
          @forelse ($datapeminjaman as $data)
            <tr>
              <td class="text-center"><strong>{{ $no++ }}</strong></td>
              <td><span class="fw-semibold">{{ $data->nama_peminjaman }}</span></td>
              <td class="text-center"><span class="badge bg-label-info">{{ $data->jumlah_barang_dipinjam }}</span></td>
              <td>
                <span class="text-muted small">
                  <i class="bx bx-calendar me-1"></i>
                  {{ \Carbon\Carbon::parse($data->tanggal_peminjaman)->format('d-m-Y') }}
                </span>
              </td>
              <td>{{ $data->barang->nama_barang ?? 'Barang Dihapus' }}</td>
              <td class="text-center">
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="bx bx-dots-vertical-rounded fs-4"></i>
                  </button>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="{{ route('peminjaman.show', $data->id) }}">
                      <i class="bx bx-show me-1 text-warning"></i> Detail
                    </a>
                    <a class="dropdown-item" href="{{ route('peminjaman.edit', $data->id) }}">
                      <i class="bx bx-edit-alt me-1 text-success"></i> Edit
                    </a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('peminjaman.destroy', $data->id) }}" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="dropdown-item text-danger">
                        <i class="bx bx-trash me-1"></i> Hapus
                      </button>
                    </form>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5">
                <div class="text-muted">
                    <i class="bx bx-info-circle fs-1 d-block mb-2"></i>
                    Data peminjaman masih kosong.
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection