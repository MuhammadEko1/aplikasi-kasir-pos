@extends('layouts.app')

@section('title', 'Struk Transaksi - ' . $transaction->kode_transaksi)

@section('content')
<div class="text-center mb-3 no-print">
    <button onclick="window.print()" class="btn btn-warning fw-bold">Cetak Struk</button>
    <a href="{{ route('pos.index') }}" class="btn btn-outline-secondary">Transaksi Baru</a>
</div>

<div class="receipt-wrapper shadow-sm">
    <div class="text-center mb-2">
        <h6 class="fw-bold mb-0">TOKO NUSANTARA</h6>
        <small>Jl. Raya Pamulang No. 45, Tangerang Selatan</small><br>
        <small>Telp: 0812-3456-7890</small>
    </div>
    <hr class="my-2">
    <div class="small">
        <div>No   : {{ $transaction->kode_transaksi }}</div>
        <div>Tgl  : {{ $transaction->tanggal_transaksi->format('d/m/Y H:i') }}</div>
        <div>Kasir: {{ $transaction->user->name }}</div>
        <div>Bayar: {{ $transaction->metode_pembayaran }}</div>
    </div>
    <hr class="my-2">

    <table class="w-100 small">
        @foreach($transaction->details as $detail)
            <tr>
                <td colspan="2" class="fw-bold">{{ $detail->product->nama_produk }}</td>
            </tr>
            <tr>
                <td>{{ $detail->qty }} x {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <hr class="my-2">
    <table class="w-100 small">
        <tr class="fw-bold">
            <td>TOTAL</td>
            <td class="text-end">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>BAYAR</td>
            <td class="text-end">Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>KEMBALI</td>
            <td class="text-end">Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</td>
        </tr>
    </table>
    <hr class="my-2">
    <div class="text-center small mt-2">
        <p class="mb-0">Terima Kasih Atas Kunjungan Anda</p>
        <small>Barang yang sudah dibeli tidak dapat ditukar</small>
    </div>
</div>
@endsection