<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $totalProduk       = Product::count();
        $stokMenipis       = Product::where('stok', '<=', 5)->orderBy('stok', 'asc')->get();
        $transaksiHariIni  = Transaction::whereDate('tanggal_transaksi', $today)->count();
        $pendapatanHariIni = Transaction::whereDate('tanggal_transaksi', $today)->sum('total_harga');
        $transaksiTerbaru  = Transaction::with('user')->latest('tanggal_transaksi')->take(6)->get();

        return view('dashboard.index', compact(
            'totalProduk',
            'stokMenipis',
            'transaksiHariIni',
            'pendapatanHariIni',
            'transaksiTerbaru'
        ));
    }
}