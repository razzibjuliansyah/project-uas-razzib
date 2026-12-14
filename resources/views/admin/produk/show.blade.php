@extends('layouts.admin')
@section('title','Detail Produk')
@section('content')
<div class="eyebrow">Detail</div><h2 class="mt-1 mb-4">{{ $produk->nama_produk }}</h2>
<div class="panel"><div class="row g-4">
  <div class="col-md-5"><img src="{{ $produk->gambar_url }}" class="img-fluid" style="border:1px solid var(--line)" alt=""></div>
  <div class="col-md-7">
    <table class="table">
      <tr><td class="text-muted2">ID Produk</td><td>#{{ str_pad($produk->id_produk, 4, '0', STR_PAD_LEFT) }}</td></tr>
      <tr><td class="text-muted2">Nama Produk</td><td>{{ $produk->nama_produk }}</td></tr>
      <tr><td class="text-muted2">Bahan</td><td>{{ $produk->bahan }}</td></tr>
      <tr><td class="text-muted2">Harga</td><td>{{ $produk->harga_rupiah }}</td></tr>
      <tr><td class="text-muted2">Pengrajin</td><td>{{ $produk->pengrajin }}</td></tr>
      <tr><td class="text-muted2">Deskripsi</td><td>{{ $produk->deskripsi ?: '-' }}</td></tr>
    </table>
    <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-gold">Edit</a>
    <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-gold">Kembali</a>
  </div>
</div></div>
@endsection
