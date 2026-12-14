@if($errors->any())
  <div class="alert-err p-3 mb-4"><b>Periksa kembali isian Anda:</b>
    <ul class="mb-0 mt-2">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<div class="row g-4">
  <div class="col-md-8">
    <label class="form-label">Nama Produk</label>
    <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk', $produk->nama_produk ?? '') }}">
  </div>
  <div class="col-md-4">
    <label class="form-label">Bahan</label>
    <input type="text" name="bahan" class="form-control @error('bahan') is-invalid @enderror" value="{{ old('bahan', $produk->bahan ?? '') }}" placeholder="Rotan, Kayu Jati, …">
  </div>
  <div class="col-md-6">
    <label class="form-label">Harga (Rp)</label>
    <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $produk->harga ?? '') }}">
  </div>
  <div class="col-md-6">
    <label class="form-label">Pengrajin</label>
    <input type="text" name="pengrajin" class="form-control @error('pengrajin') is-invalid @enderror" value="{{ old('pengrajin', $produk->pengrajin ?? '') }}">
  </div>
  <div class="col-12">
    <label class="form-label">Deskripsi (opsional)</label>
    <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
  </div>
  <div class="col-12">
    <label class="form-label">Gambar {{ isset($produk) ? '(kosongkan jika tidak diganti)' : '' }}</label>
    <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror" onchange="pv(this)">
    <img id="pv" src="{{ isset($produk) ? $produk->gambar_url : '' }}" class="mt-3 {{ isset($produk) ? '' : 'd-none' }}" style="max-height:180px;border:1px solid var(--line)" alt="">
  </div>
</div>
<div class="mt-4 d-flex gap-2">
  <button class="btn btn-gold">Simpan</button>
  <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-gold">Batal</a>
</div>
<script>
function pv(i){ if(i.files[0]){ const e=document.getElementById('pv'); e.src=URL.createObjectURL(i.files[0]); e.classList.remove('d-none'); } }
</script>
