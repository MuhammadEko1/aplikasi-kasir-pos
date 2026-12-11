@extends('layouts.app')

@section('title', 'Laporan Penjualan - Toko Nusantara')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Laporan Penjualan Toko Nusantara</h4>
    <button onclick="window.print()" class="btn btn-dark no-print">Cetak Laporan</button>
</div>

<div class="card border-0 shadow-sm mb-3 no-print">
    <div class="card-body">
        <form action="{{ route('reports.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="tanggal_awal" value="{{ $tanggalAwal }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="form-control">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-warning fw-bold w-100">Filter Laporan</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Total Pendapatan</small>
            <h4 class="fw-bold text-success mb-0">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Jumlah Transaksi</small>
            <h4 class="fw-bold mb-0">{{ $totalTransaksi }} Nota</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3">
            <small class="text-muted">Total Barang Terjual</small>
            <h4 class="fw-bold mb-0">{{ $totalItem }} Item</h4>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Rincian Item</th>
                    <th>Metode</th>
                    <th class="text-end">Total</th>
                    <th class="no-print">Struk</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td class="fw-semibold">{{ $trx->kode_transaksi }}</td>
                        <td>{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->user->name }}</td>
                        <td>
                            <ul class="mb-0 ps-3 small">
                                @foreach($trx->details as $d)
                                    <li>{{ $d->product->nama_produk }} ({{ $d->qty }}x)</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ $trx->metode_pembayaran }}</td>
                        <td class="text-end fw-bold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td class="no-print">
                            <a href="{{ route('pos.receipt', $trx->id) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection