@extends('layouts.app')
@section('judul', 'Ubah Buku')

@section('konten')
  <h3>Ubah Data Buku</h3>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('buku.update', $buku) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Kode Buku</label>
      <input type="text" name="kode_buku" class="form-control" value="{{ old('kode_buku', $buku->kode_buku) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Judul Buku</label>
      <input type="text" name="judul" class="form-control" value="{{ old('judul', $buku->judul) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Penulis</label>
      <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $buku->penulis) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Tahun Terbit</label>
      <input type="number" name="tahun_terbit" class="form-control" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Stok</label>
      <input type="number" name="stok" class="form-control" value="{{ old('stok', $buku->stok) }}">
    </div>
    <button type="submit" class="btn btn-warning">Perbarui</button>
    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
  </form>
@endsection