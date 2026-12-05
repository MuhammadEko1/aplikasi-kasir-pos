<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal  = $request->query('tanggal_awal', date('Y-m-d'));
        $tanggalAkhir = $request->query('tanggal_akhir', date('Y-m-d'));

        $transactions = Transaction::with(['user', 'details.product'])
            ->whereDate('tanggal_transaksi', '>=', $tanggalAwal)
            ->whereDate('tanggal_transaksi', '<=', $tanggalAkhir)
            ->latest('tanggal_transaksi')
            ->get();

        $totalOmzet     = $transactions->sum('total_harga');
        $totalTransaksi = $transactions->count();
        $totalItem      = $transactions->sum(function ($trx) {
            return $trx->details->sum('qty');
        });

        return view('reports.index', compact(
            'transactions',
            'tanggalAwal',
            'tanggalAkhir',
            'totalOmzet',
            'totalTransaksi',
            'totalItem'
        ));
    }
}