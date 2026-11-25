@extends('layouts.app')
@section('judul', 'Tambah Alat')

@section('konten')
  <h2>Tambah Alat Baru</h2>

  @if ($errors->any())
    <ul style="color:red">
      @foreach ($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  @endif

  <form method="POST" action="{{ route('alat.store') }}">
    @csrf
    <p>Kode: <br><input name="kode" value="{{ old('kode') }}"></p>
    <p>Nama: <br><input name="nama" value="{{ old('nama') }}"></p>
    <p>Stok: <br><input name="stok" type="number" value="{{ old('stok') }}"></p>
    <p>Kondisi: <br>
      <select name="kondisi">
        <option value="baik">baik</option>
        <option value="rusak ringan">rusak ringan</option>
        <option value="rusak berat">rusak berat</option>
      </select>
    </p>
    <p>Lokasi: <br><input name="lokasi" value="{{ old('lokasi') }}"></p>
    <button type="submit">Simpan</button>
    <a href="{{ route('alat.index') }}">Batal</a>
  </form>
@endsection