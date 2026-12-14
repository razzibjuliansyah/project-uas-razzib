@extends('layouts.admin')
@section('title','Edit Produk')
@section('content')
<div class="eyebrow">Ubah Data</div><h2 class="mt-1 mb-4">Edit Produk #{{ str_pad($produk->id_produk, 4, '0', STR_PAD_LEFT) }}</h2>
<form class="panel" method="POST" action="{{ route('admin.produk.update', $produk) }}" enctype="multipart/form-data">
  @csrf @method('PUT') @include('admin.produk._form')
</form>
@endsection
