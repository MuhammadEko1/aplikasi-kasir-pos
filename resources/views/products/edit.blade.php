@extends('layouts.app')

@section('title', 'Edit Produk - Toko Nusantara')

@section('content')
<div class="mb-3">
    <h4 class="fw-bold">Edit Produk: {{ $product->nama_produk }}</h4>
</div>

<div class="card border-0 shadow-sm" style="max-width: 720px;">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kode Produk</label>
                    <input type="text" name="kode_produk" class="form-control" value="{{ old('kode_produk', $product->kode_produk) }}" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $product->nama_produk) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli', $product->harga_beli) }}" min="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" class="form-control" value="{{ old('harga_jual', $product->harga_jual) }}" min="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', $product->stok) }}" min="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Satuan</label>
                    <input type="text" name="satuan" class="form-control" value="{{ old('satuan', $product->satuan) }}" required>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-warning fw-bold">Perbarui Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection