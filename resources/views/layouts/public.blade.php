<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Aurum Kriya') — Kerajinan Tangan Nusantara</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital,wght@0,500;0,700;1,500&display=swap" rel="stylesheet">
  <link href="{{ asset('css/luxury.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg nav-lux fixed-top">
  <div class="container">
    <a class="navbar-brand brand" href="{{ route('home') }}">Aurum<span>.</span>Kriya</a>
    <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#nv"><span class="navbar-toggler-icon" style="filter:invert(1)"></span></button>
    <div class="collapse navbar-collapse" id="nv">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('koleksi','katalog.show') ? 'active' : '' }}" href="{{ route('koleksi') }}">Koleksi</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang</a></li>
        <li class="nav-item">
          @auth <a class="btn btn-outline-gold btn-sm py-2" href="{{ route('admin.produk.index') }}">Dashboard</a>
          @else <a class="btn btn-outline-gold btn-sm py-2" href="{{ route('login') }}">Masuk</a> @endauth
        </li>
      </ul>
    </div>
  </div>
</nav>

@yield('content')

<footer class="footer text-center">
  <div class="container">
    <div class="serif fs-4 mb-2" style="color:var(--cream)">Aurum<span class="text-gold">.</span>Kriya</div>
    <div class="mb-3 d-flex justify-content-center gap-4">
      <a href="{{ route('home') }}">Beranda</a><a href="{{ route('koleksi') }}">Koleksi</a><a href="{{ route('tentang') }}">Tentang</a>
    </div>
    <div>Karya Ujian Akhir Semester Rekayasa Web — Razzib Juliansyah · NIM 251011701057 · Kelas 03 SIFE 001</div>
    <div class="mt-1">Universitas Pamulang · Sistem Informasi S-1 · {{ date('Y') }}</div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
