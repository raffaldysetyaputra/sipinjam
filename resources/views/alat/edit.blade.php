@extends('layouts.app')
@section('judul', 'Ubah Alat')

@section('konten')
  <h2>Ubah Data Alat</h2>

  @if ($errors->any())
    <ul style="color:red">
      @foreach ($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  @endif

  <form method="POST" action="{{ route('alat.update', $alat) }}">
    @csrf
    @method('PUT')
    <p>Kode: <br><input name="kode" value="{{ old('kode', $alat->kode) }}"></p>
    <p>Nama: <br><input name="nama" value="{{ old('nama', $alat->nama) }}"></p>
    <p>Stok: <br><input name="stok" type="number" value="{{ old('stok', $alat->stok) }}"></p>
    <p>Kondisi: <br>
      <select name="kondisi">
        <option value="baik" {{ $alat->kondisi == 'baik' ? 'selected' : '' }}>baik</option>
        <option value="rusak ringan" {{ $alat->kondisi == 'rusak ringan' ? 'selected' : '' }}>rusak ringan</option>
        <option value="rusak berat" {{ $alat->kondisi == 'rusak berat' ? 'selected' : '' }}>rusak berat</option>
      </select>
    </p>
    <p>Lokasi: <br><input name="lokasi" value="{{ old('lokasi', $alat->lokasi) }}"></p>
    <button type="submit">Perbarui</button>
    <a href="{{ route('alat.index') }}">Batal</a>
  </form>
@endsection