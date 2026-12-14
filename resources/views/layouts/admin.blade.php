<!DOCTYPE html>
<html lang="id"><head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Dashboard') — Aurum Kriya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital,wght@0,500;1,500&display=swap" rel="stylesheet">
  <link href="{{ asset('css/luxury.css') }}" rel="stylesheet">
</head><body>
<aside class="side">
  <div class="brand mb-5">Aurum<span>.</span>Kriya</div>
  <div class="eyebrow mb-2" style="font-size:.62rem">Menu</div>
  <a class="m {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}" href="{{ route('admin.produk.index') }}">Data Produk</a>
  <a class="m" href="{{ route('home') }}" target="_blank">Lihat Situs</a>
  <form method="POST" action="{{ route('logout') }}" class="mt-4">@csrf
    <button class="btn-sm-lux w-100 py-2">Keluar</button>
  </form>
  <div class="small text-muted2 mt-5">Masuk sebagai<br><span style="color:var(--cream)">{{ auth()->user()->name }}</span></div>
</aside>
<main class="main">
  @if(session('success'))<div class="alert-lux p-3 mb-4">{{ session('success') }}</div>@endif
  @yield('content')
  <div class="small text-muted2 mt-5">© {{ date('Y') }} Prodi Sistem Informasi · Universitas Pamulang</div>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body></html>
