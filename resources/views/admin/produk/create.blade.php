@extends('layouts.admin')
@section('title','Tambah Produk')
@section('content')
<div class="eyebrow">Produk Baru</div><h2 class="mt-1 mb-4">Tambah Produk</h2>
<form class="panel" method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data">
  @csrf @include('admin.produk._form')
</form>
@endsection
