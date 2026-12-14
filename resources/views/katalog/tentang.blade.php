@extends('layouts.public')
@section('title','Tentang')
@section('content')
<header class="page-head text-center">
  <div class="container">
    <div class="eyebrow">Tentang Kami</div>
    <h1 class="display-4 mt-2">Kisah di Balik Setiap Karya</h1>
    <div class="divider"></div>
  </div>
</header>

<section class="section pt-4">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6"><img src="{{ asset('images/logo.jpeg') }}" class="img-fluid" style="border:1px solid var(--line);padding:10px" alt="Tentang Aurum Kriya"></div>
      <div class="col-lg-6">
        <div class="eyebrow">Siapa Kami</div>
        <h2 class="display-6 mt-2 mb-3">Kemewahan yang lahir dari kesabaran</h2>
        <p class="text-muted2">Aurum Kriya menghubungkan pengrajin lokal dengan para penikmat karya bernilai seni. Setiap produk dipilih dengan teliti, dari rotan, tanah liat, kayu jati, hingga kulit tempa, dibuat tanpa tergesa agar tiap detailnya bermakna.</p>
        <p class="text-muted2">Kami percaya kerajinan tangan bukan sekadar benda, melainkan warisan yang terus hidup dari generasi ke generasi.</p>
        <a href="{{ route('koleksi') }}" class="btn btn-gold mt-2">Lihat Koleksi</a>
      </div>
    </div>
  </div>
</section>

<section class="section" style="background:var(--bg2);border-top:1px solid var(--line);border-bottom:1px solid var(--line)">
  <div class="container">
    <div class="text-center mb-5"><div class="eyebrow">Nilai Kami</div><h2 class="display-6 mt-2">Tiga Prinsip</h2><div class="divider"></div></div>
    <div class="row g-4">
      @foreach([['I','Dibuat dengan Tangan','Tanpa produksi massal. Setiap karya dikerjakan satu per satu oleh pengrajin berpengalaman.'],['II','Bahan Pilihan','Rotan, kayu jati, tanah liat, bambu, dan kulit nabati yang dipilih karena kualitas dan keberlanjutannya.'],['III','Mendukung Pengrajin','Karya Anda memberi penghidupan langsung bagi pengrajin lokal dan menjaga tradisi tetap hidup.']] as [$no,$judul,$isi])
      <div class="col-md-4"><div class="p-card p-4 text-center">
        <div class="serif text-gold fs-1 mb-2">{{ $no }}</div>
        <h4>{{ $judul }}</h4>
        <p class="text-muted2 mb-0">{{ $isi }}</p>
      </div></div>
      @endforeach
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row text-center g-4">
      <div class="col-4 stat"><b>{{ $total }}</b><small>Karya Eksklusif</small></div>
      <div class="col-4 stat"><b>{{ $totalPengrajin }}</b><small>Pengrajin</small></div>
      <div class="col-4 stat"><b>{{ $totalBahan }}</b><small>Jenis Bahan</small></div>
    </div>
  </div>
</section>
@endsection
