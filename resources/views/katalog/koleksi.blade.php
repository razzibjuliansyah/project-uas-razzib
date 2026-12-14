@extends('layouts.public')
@section('title','Koleksi')
@section('content')
<header class="page-head text-center">
  <div class="container">
    <div class="eyebrow">Katalog</div>
    <h1 class="display-4 mt-2">Koleksi Karya</h1>
    <div class="divider"></div>
    <p class="text-muted2 mx-auto" style="max-width:560px">Temukan karya tangan yang sesuai dengan selera Anda, dari rotan, kayu, tanah liat, hingga kulit.</p>
  </div>
</header>

<section class="section pt-4">
  <div class="container">
    <form method="GET" action="{{ route('koleksi') }}" class="row g-3 justify-content-center mb-5">
      <div class="col-md-5"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk atau pengrajin…"></div>
      <div class="col-md-3">
        <select name="bahan" class="form-select">
          <option value="">Semua Bahan</option>
          @foreach($daftarBahan as $b)<option value="{{ $b }}" @selected(request('bahan')==$b)>{{ $b }}</option>@endforeach
        </select>
      </div>
      <div class="col-md-auto d-flex gap-2">
        <button class="btn btn-gold">Cari</button>
        @if(request('q') || request('bahan'))<a href="{{ route('koleksi') }}" class="btn btn-outline-gold">Reset</a>@endif
      </div>
    </form>

    <div class="text-muted2 small mb-3">Menampilkan {{ $produks->count() }} karya</div>
    <div class="row g-4">
      @forelse($produks as $p)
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
      @empty
      <div class="col-12 text-center text-muted2 py-5">Belum ada produk yang cocok dengan pencarian Anda.</div>
      @endforelse
    </div>
  </div>
</section>
@endsection
