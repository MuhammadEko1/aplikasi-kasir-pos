@extends('layouts.app')

@section('title', 'Tambah Produk - Toko Nusantara')

@section('content')
<div class="mb-3">
    <h4 class="fw-bold">Tambah Produk Baru</h4>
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

        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kode Produk</label>
                    <input type="text" name="kode_produk" class="form-control" value="{{ old('kode_produk', $autoCode) }}" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli', 0) }}" min="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" class="form-control" value="{{ old('harga_jual') }}" min="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stok Awal</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', 0) }}" min="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Satuan</label>
                    <input type="text" name="satuan" class="form-control" value="{{ old('satuan', 'Pcs') }}" placeholder="Pcs / Botol / Bungkus / Kg" required>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-warning fw-bold">Simpan Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection