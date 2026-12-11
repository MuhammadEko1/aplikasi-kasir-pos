@extends('layouts.app')

@section('title', 'Data Produk - Toko Nusantara')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Data Produk & Stok</h4>
    <a href="{{ route('products.create') }}" class="btn btn-warning fw-semibold">+ Tambah Produk</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('products.index') }}" method="GET" class="row g-2">
            <div class="col-md-10">
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari kode atau nama produk...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga Beli</th>
                    <th class="text-end">Harga Jual</th>
                    <th class="text-center">Stok</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="fw-semibold">{{ $product->kode_produk }}</td>
                        <td>{{ $product->nama_produk }}</td>
                        <td><span class="badge bg-secondary">{{ $product->category->nama_kategori }}</span></td>
                        <td class="text-end">Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="badge {{ $product->stok <= 5 ? 'bg-danger' : 'bg-success' }}">
                                {{ $product->stok }} {{ $product->satuan }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Data produk tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection