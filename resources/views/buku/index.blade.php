@extends('layouts.app')
@section('judul', 'Daftar Buku')

@section('konten')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Koleksi Buku</h3>
    <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
  </div>

  @if (session('sukses'))
    <div class="alert alert-success">
      {{ session('sukses') }}
    </div>
  @endif

  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
      <tr>
        <th>Kode Buku</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun</th>
        <th>Stok</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($buku as $b)
        <tr>
          <td>{{ $b->kode_buku }}</td>
          <td>{{ $b->judul }}</td>
          <td>{{ $b->penulis }}</td>
          <td>{{ $b->tahun_terbit }}</td>
          <td>{{ $b->stok }}</td>
          <td>
            <a href="{{ route('buku.show', $b) }}" class="btn btn-info btn-sm text-white">Detail</a>
            <a href="{{ route('buku.edit', $b) }}" class="btn btn-warning btn-sm">Ubah</a>
            <form method="POST" action="{{ route('buku.destroy', $b) }}" class="d-inline" onsubmit="return confirm('Yakin hapus buku ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="text-center text-muted">Belum ada data buku.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  {{ $buku->links() }}
@endsection