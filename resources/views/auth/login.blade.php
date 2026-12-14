<!DOCTYPE html>
<html lang="id"><head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk — Aurum Kriya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital,wght@0,500;1,500&display=swap" rel="stylesheet">
  <link href="{{ asset('css/luxury.css') }}" rel="stylesheet">
</head><body>
<div class="login-wrap px-3">
  <div class="login-box">
    <div class="text-center mb-4">
      <div class="serif fs-2">Aurum<span class="text-gold">.</span>Kriya</div>
      <div class="eyebrow mt-2">Area Administrator</div>
      <div class="divider"></div>
    </div>
    <form method="POST" action="{{ route('login.process') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" value="{{ old('username') }}" class="form-control" autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control">
      </div>
      @if($errors->any())
        <div class="alert-err p-2 px-3 small mb-3">{{ $errors->first() }}</div>
      @endif
      <button class="btn btn-gold w-100 mt-2">Masuk</button>
      <div class="text-center mt-4"><a href="{{ route('home') }}" class="small text-muted2">← Kembali ke beranda</a></div>
    </form>
  </div>
</div>
</body></html>
