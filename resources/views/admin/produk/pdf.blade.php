<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Laporan Produk</title>
<style>
  body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#222}
  h2{text-align:center;margin:0} .sub{text-align:center;color:#666;margin:4px 0 16px}
  table{width:100%;border-collapse:collapse} th{background:#1a1713;color:#e8cf8e;padding:8px;text-align:left}
  td{border-bottom:1px solid #ccc;padding:6px;vertical-align:middle} img{width:46px;height:46px;object-fit:cover}
  .ft{margin-top:20px;text-align:right;color:#666}
</style></head><body>
<h2>LAPORAN DATA PRODUK KERAJINAN TANGAN</h2>
<div class="sub">Aurum Kriya · Dicetak {{ now()->format('d-m-Y H:i') }}</div>
<table>
  <thead><tr><th>No</th><th>ID</th><th>Gambar</th><th>Nama Produk</th><th>Bahan</th><th>Harga</th><th>Pengrajin</th></tr></thead>
  <tbody>
  @foreach($produks as $p)
    <tr><td>{{ $loop->iteration }}</td><td>#{{ str_pad($p->id_produk,4,'0',STR_PAD_LEFT) }}</td>
      <td><img src="{{ public_path('images/produk/'.$p->gambar) }}"></td>
      <td>{{ $p->nama_produk }}</td><td>{{ $p->bahan }}</td><td>{{ $p->harga_rupiah }}</td><td>{{ $p->pengrajin }}</td></tr>
  @endforeach
  </tbody>
</table>
<div class="ft">Total: {{ $produks->count() }} produk · Razzib Juliansyah (251011701057)</div>
</body></html>
