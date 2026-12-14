@extends('layouts.admin')
@section('title','Data Produk')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
  <div><div class="eyebrow">Dashboard</div><h2 class="mt-1 mb-0">Data Produk Kerajinan Tangan</h2></div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.produk.pdf') }}" target="_blank" class="btn btn-outline-gold">Export PDF</a>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-gold">+ Tambah Produk</a>
  </div>
</div>
<div class="panel">
  <table id="tabel" class="table">
    <thead><tr><th>No</th><th>ID</th><th>Gambar</th><th>Nama Produk</th><th>Bahan</th><th>Harga</th><th>Pengrajin</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @foreach($produks as $p)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>#{{ str_pad($p->id_produk, 4, '0', STR_PAD_LEFT) }}</td>
        <td><img src="{{ $p->gambar_url }}" class="thumb" alt=""></td>
        <td>{{ $p->nama_produk }}</td>
        <td>{{ $p->bahan }}</td>
        <td data-order="{{ $p->harga }}">{{ $p->harga_rupiah }}</td>
        <td>{{ $p->pengrajin }}</td>
        <td class="text-end text-nowrap">
          <a href="{{ route('admin.produk.show', $p) }}" class="btn-sm-lux">Lihat</a>
          <a href="{{ route('admin.produk.edit', $p) }}" class="btn-sm-lux">Edit</a>
          <form action="{{ route('admin.produk.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
            @csrf @method('DELETE')<button class="btn-sm-lux del">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
@push('scripts')
<script>
  new DataTable('#tabel', {
    columnDefs: [{ orderable:false, targets:[2,7] }],
    language: { search:'Cari:', lengthMenu:'Tampilkan _MENU_ data', info:'Menampilkan _START_–_END_ dari _TOTAL_ data',
      zeroRecords:'Data tidak ditemukan', paginate:{ previous:'‹', next:'›' } }
  });
</script>
@endpush