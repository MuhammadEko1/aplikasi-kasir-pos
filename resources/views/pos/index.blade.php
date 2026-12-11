@extends('layouts.app')

@section('title', 'Kasir POS - Toko Nusantara')

@section('content')
<div class="row g-3">
    <!-- Kolom Kiri: Daftar Produk -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-7">
                        <input type="text" id="searchProduct" class="form-control" placeholder="Cari nama produk atau kode barang (BRG-...)...">
                    </div>
                    <div class="col-md-5">
                        <select id="filterCategory" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-2" id="productGrid">
            @foreach($products as $product)
                <div class="col-sm-6 col-md-4 product-item-col"
                     data-name="{{ $product->nama_produk }}"
                     data-code="{{ $product->kode_produk }}"
                     data-category="{{ $product->category_id }}">
                    <div class="product-card p-3 h-100 d-flex flex-column justify-content-between"
                         data-id="{{ $product->id }}"
                         data-name="{{ $product->nama_produk }}"
                         data-price="{{ $product->harga_jual }}"
                         data-stock="{{ $product->stok }}">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-light text-dark border">{{ $product->kode_produk }}</span>
                                <small class="text-muted">Stok: {{ $product->stok }}</small>
                            </div>
                            <h6 class="fw-bold mb-1" style="font-size: 14px;">{{ $product->nama_produk }}</h6>
                            <small class="text-muted">{{ $product->category->nama_kategori }}</small>
                        </div>
                        <div class="mt-3 pt-2 border-top">
                            <span class="fw-bold text-warning">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</span>
                            <small class="text-muted">/ {{ $product->satuan }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Kolom Kanan: Keranjang Kasir -->
    <div class="col-lg-5">
        <div class="cart-panel p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                <h5 class="fw-bold mb-0">Keranjang Belanja</h5>
                <button type="button" id="btnClearCart" class="btn btn-sm btn-outline-danger">Reset</button>
            </div>

            <div class="table-responsive" style="max-height: 290px; overflow-y: auto;">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="cartTableBody">
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada produk dipilih. Klik produk di sebelah kiri.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-top pt-3 mt-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-semibold">Total Belanja:</span>
                    <h4 class="fw-bold text-dark mb-0" id="totalHargaDisplay" data-total="0">Rp 0</h4>
                </div>

                <div class="mb-2">
                    <label class="form-label small fw-semibold mb-1">Metode Pembayaran</label>
                    <select id="metodePembayaran" class="form-select form-select-sm">
                        <option value="Tunai">Tunai (Cash)</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Transfer">Transfer Bank</option>
                    </select>
                </div>

                <div class="mb-2">
                    <label class="form-label small fw-semibold mb-1">Nominal Bayar (Rp)</label>
                    <div class="input-group">
                        <input type="number" id="inputBayar" class="form-control fw-bold" placeholder="0" min="0">
                        <button type="button" id="btnUangPas" class="btn btn-outline-secondary btn-sm">Uang Pas</button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded mb-3">
                    <span class="small fw-semibold">Kembalian:</span>
                    <span class="fw-bold fs-6" id="kembalianDisplay">Rp 0</span>
                </div>

                <button type="button" id="btnCheckout" data-url="{{ route('pos.store') }}" class="btn btn-warning w-100 fw-bold py-2">
                    Proses & Cetak Struk
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pos.js') }}"></script>
@endpush