@extends('layouts.app')
@section('judul', 'Daftar Alat')

@section('konten')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Inventaris Alat</h3>
    <a href="{{ route('alat.create') }}" class="btn btn-primary">+ Tambah Alat</a>
  </div>

  {{-- Form Pencarian Bootstrap --}}
  <form method="GET" action="{{ route('alat.index') }}" class="row g-2 mb-3">
    <div class="col-auto">
      <input type="text" name="cari" class="form-control" value="{{ request('cari') }}" placeholder="Cari nama alat...">
    </div>
    <div class="col-auto">
      <button type="submit" class="btn btn-secondary">Cari</button>
      @if(request('cari'))
        <a href="{{ route('alat.index') }}" class="btn btn-outline-danger">Reset</a>
      @endif
    </div>
  </form>

  {{-- Pesan Sukses Bootstrap --}}
  @if (session('sukses'))
    <div class="alert alert-success">
      {{ session('sukses') }}
    </div>
  @endif

  {{-- Tabel Bootstrap --}}
  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
      <tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>Stok</th>
        <th>Kondisi</th>
        <th>Lokasi</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($alat as $a)
        <tr @if($a->stok == 0) class="table-danger" @endif>
          <td>{{ $a->kode }}</td>
          <td>{{ $a->nama }}</td>
          <td>
            @if ($a->stok == 0)
              <span class="badge bg-danger">0 (Habis)</span>
            @else
              {{ $a->stok }}
            @endif
          </td>
          <td>{{ $a->kondisi }}</td>
          <td>{{ $a->lokasi ?? '-' }}</td>
          <td>
            <a href="{{ route('alat.show', $a) }}" class="btn btn-info btn-sm text-white">Detail</a>
            <a href="{{ route('alat.edit', $a) }}" class="btn btn-warning btn-sm">Ubah</a>
            <form method="POST" action="{{ route('alat.destroy', $a) }}" class="d-inline" onsubmit="return confirm('Yakin hapus alat ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="text-center text-muted">Belum ada data alat.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $alat->links() }}
@endsection