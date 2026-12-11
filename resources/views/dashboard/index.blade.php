@extends('layouts.app')

@section('title', 'Dashboard - Toko Nusantara')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard Toko Nusantara</h4>
        <small class="text-muted">Ringkasan operasional penjualan hari ini ({{ date('d M Y') }})</small>
    </div>
    <a href="{{ route('pos.index') }}" class="btn btn-warning fw-semibold">+ Transaksi Baru</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted text-uppercase fw-semibold">Pendapatan Hari Ini</small>
                <h3 class="fw-bold text-success mt-1 mb-0">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted text-uppercase fw-semibold">Transaksi Hari Ini</small>
                <h3 class="fw-bold text-primary mt-1 mb-0">{{ $transaksiHariIni }} Transaksi</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted text-uppercase fw-semibold">Total Jenis Produk</small>
                <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalProduk }} Produk</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Transaksi Terbaru</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Waktu</th>
                            <th>Kasir</th>
                            <th class="text-end">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $trx)
                            <tr>
                                <td class="fw-semibold">{{ $trx->kode_transaksi }}</td>
                                <td>{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                                <td>{{ $trx->user->name }}</td>
                                <td class="text-end">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('pos.receipt', $trx->id) }}" class="btn btn-sm btn-outline-secondary">Struk</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold text-danger">Peringatan Stok Menipis (&le; 5)</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stokMenipis as $item)
                            <tr>
                                <td>{{ $item->nama_produk }}</td>
                                <td class="text-end"><span class="badge bg-danger">{{ $item->stok }} {{ $item->satuan }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-3">Semua stok produk aman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection