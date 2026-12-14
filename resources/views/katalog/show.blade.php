@extends('layouts.public')
@section('title', $produk->nama_produk)
@section('content')
<section class="section" style="padding-top:9rem">
  <div class="container">
    <a href="{{ route('koleksi') }}" class="small text-muted2">← Kembali ke koleksi</a>
    <div class="row g-5 mt-1">
      <div class="col-lg-6"><div class="p-card"><img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}"></div></div>
      <div class="col-lg-6">
        <span class="badge-gold badge">{{ $produk->bahan }}</span>
        <h1 class="display-5 mt-3">{{ $produk->nama_produk }}</h1>
        <div class="divider mx-0 ms-0" style="margin-left:0!important"></div>
        <div class="price fs-2 mb-4">{{ $produk->harga_rupiah }}</div>
        <p class="text-muted2 mb-4">{{ $produk->deskripsi ?: 'Karya tangan eksklusif dengan sentuhan detail yang teliti.' }}</p>
        <table class="table w-auto">
          <tr><td class="text-muted2 pe-5">ID Produk</td><td>#{{ str_pad($produk->id_produk, 4, '0', STR_PAD_LEFT) }}</td></tr>
          <tr><td class="text-muted2">Bahan</td><td>{{ $produk->bahan }}</td></tr>
          <tr><td class="text-muted2">Pengrajin</td><td>{{ $produk->pengrajin }}</td></tr>
        </table>
      </div>
    </div>

    @if($terkait->count())
    <h3 class="mt-5 mb-4">Karya Serupa</h3>
    <div class="row g-4">
      @foreach($terkait as $p)
      <div class="col-md-4"><a href="{{ route('katalog.show', $p) }}" style="color:inherit"><div class="p-card">
        <div class="img"><img src="{{ $p->gambar_url }}" alt=""></div>
        <div class="body"><h5>{{ $p->nama_produk }}</h5><div class="price">{{ $p->harga_rupiah }}</div></div>
      </div></a></div>
      @endforeach
    </div>
    @endif
  </div>
</section>
@endsection
