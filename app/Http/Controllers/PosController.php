<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $products   = Product::with('category')->where('stok', '>', 0)->orderBy('nama_produk')->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('pos.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items'             => 'required|array|min:1',
            'items.*.id'        => 'required|exists:products,id',
            'items.*.qty'       => 'required|integer|min:1',
            'bayar'             => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:Tunai,QRIS,Transfer',
        ]);

        DB::beginTransaction();

        try {
            $totalHarga = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['id']);

                if ($product->stok < $item['qty']) {
                    DB::rollBack();
                    return response()->json([
                        'status'  => 'error',
                        'message' => "Stok {$product->nama_produk} tidak mencukupi (tersisa {$product->stok}).",
                    ], 422);
                }

                $subtotal = $product->harga_jual * $item['qty'];
                $totalHarga += $subtotal;

                $preparedItems[] = [
                    'product'      => $product,
                    'qty'          => $item['qty'],
                    'harga_satuan' => $product->harga_jual,
                    'subtotal'     => $subtotal,
                ];
            }

            if ($validated['bayar'] < $totalHarga) {
                DB::rollBack();
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Nominal pembayaran kurang dari total belanja.',
                ], 422);
            }

            $countToday = Transaction::whereDate('created_at', today())->count() + 1;
            $kodeTransaksi = 'TRX-' . date('Ymd') . '-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);

            $transaction = Transaction::create([
                'kode_transaksi'    => $kodeTransaksi,
                'user_id'           => Auth::id(),
                'tanggal_transaksi' => now(),
                'total_harga'       => $totalHarga,
                'bayar'             => $validated['bayar'],
                'kembalian'         => $validated['bayar'] - $totalHarga,
                'metode_pembayaran' => $validated['metode_pembayaran'],
            ]);

            foreach ($preparedItems as $pItem) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $pItem['product']->id,
                    'qty'            => $pItem['qty'],
                    'harga_satuan'   => $pItem['harga_satuan'],
                    'subtotal'       => $pItem['subtotal'],
                ]);

                $pItem['product']->decrement('stok', $pItem['qty']);
            }

            DB::commit();

            return response()->json([
                'status'       => 'success',
                'message'      => 'Transaksi berhasil disimpan!',
                'redirect_url' => route('pos.receipt', $transaction->id),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load(['user', 'details.product']);
        return view('pos.receipt', compact('transaction'));
    }
}