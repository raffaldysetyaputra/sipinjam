@extends('layouts.app')
@section('judul', 'Detail Buku')

@section('konten')
  <h3>Detail Data Buku</h3>
  <ul class="list-group mb-3">
    <li class="list-group-item"><strong>Kode Buku:</strong> {{ $buku->kode_buku }}</li>
    <li class="list-group-item"><strong>Judul:</strong> {{ $buku->judul }}</li>
    <li class="list-group-item"><strong>Penulis:</strong> {{ $buku->penulis }}</li>
    <li class="list-group-item"><strong>Tahun Terbit:</strong> {{ $buku->tahun_terbit }}</li>
    <li class="list-group-item"><strong>Stok:</strong> {{ $buku->stok }}</li>
  </ul>
  <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
@endsection