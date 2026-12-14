@extends('layouts.public')
@section('title','Beranda')
@section('content')
<section class="hero">
  <div class="container pt-5">
    <div class="row"><div class="col-lg-8">
      <div class="eyebrow mb-4">Handmade · Heritage · Haute</div>
      <h1 class="mb-4">Seni yang lahir dari <em>tangan</em>, bukan mesin.</h1>
      <p class="fs-5 mb-5">Koleksi kerajinan tangan pilihan dari para pengrajin Nusantara. Setiap karya membawa cerita, kesabaran, dan kemewahan yang sunyi.</p>
      <div class="d-flex flex-wrap gap-3 mb-5">
        <a href="{{ route('koleksi') }}" class="btn btn-gold">Jelajahi Koleksi</a>
        <a href="{{ route('tentang') }}" class="btn btn-outline-gold">Kisah Kami</a>
      </div>
      <div class="d-flex gap-5">
        <div class="stat"><b>{{ $total }}</b><small>Karya Eksklusif</small></div>
        <div class="stat"><b>{{ $totalPengrajin }}</b><small>Pengrajin</small></div>
        <div class="stat"><b>100%</b><small>Buatan Tangan</small></div>
      </div>
    </div></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="text-center mb-5">
      <div class="eyebrow">Karya Terbaru</div>
      <h2 class="display-5 mt-2">Pilihan Kurator</h2>
      <div class="divider"></div>
    </div>
    <div class="row g-4">
      @foreach($unggulan as $p)
      <div class="col-md-6 col-lg-4">
        <a href="{{ route('katalog.show', $p) }}" class="d-block h-100" style="color:inherit">
          <div class="p-card">
            <div class="img"><img src="{{ $p->gambar_url }}" alt="{{ $p->nama_produk }}" loading="lazy"></div>
            <div class="body">
              <span class="badge-gold badge">{{ $p->bahan }}</span>
              <h4 class="mt-3 mb-1">{{ $p->nama_produk }}</h4>
              <div class="text-muted2 small mb-3">oleh {{ $p->pengrajin }}</div>
              <div class="price">{{ $p->harga_rupiah }}</div>
            </div>
          </div>
        </a>
      </div>
      @endforeach
    </div>
    <div class="text-center mt-5"><a href="{{ route('koleksi') }}" class="btn btn-outline-gold">Lihat Semua Koleksi</a></div>
  </div>
</section>

<section class="section text-center" style="background:var(--bg2);border-top:1px solid var(--line)">
  <div class="container" style="max-width:720px">
    <div class="eyebrow">Filosofi</div>
    <h2 class="display-6 mt-2 mb-3">Kemewahan yang lahir dari kesabaran</h2>
    <p class="text-muted2 mb-4">Tak ada dua karya yang benar-benar sama. Itulah yang membuatnya berharga.</p>
    <a href="{{ route('tentang') }}" class="btn btn-gold">Baca Selengkapnya</a>
  </div>
</section>
@endsection
