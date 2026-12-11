<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Kasir
        $admin = User::create([
            'name' => 'Fuad Owner (Admin)',
            'username' => 'admin',
            'email' => 'admin@tokonusantara.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $kasir = User::create([
            'name' => 'Rina Kasir',
            'username' => 'kasir',
            'email' => 'kasir@tokonusantara.com',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
        ]);

        // 2. Kategori Produk
        $catSembako = Category::create(['nama_kategori' => 'Sembako', 'deskripsi' => 'Bahan pokok sehari-hari']);
        $catMinuman = Category::create(['nama_kategori' => 'Minuman', 'deskripsi' => 'Minuman kemasan botol dan gelas']);
        $catSnack   = Category::create(['nama_kategori' => 'Makanan Ringan', 'deskripsi' => 'Biskuit, keripik, dan roti']);
        $catRumah   = Category::create(['nama_kategori' => 'Kebutuhan Rumah', 'deskripsi' => 'Sabun, detergen, dan perlengkapan mandi']);

        // 3. Produk Toko Nusantara
        $p1 = Product::create([
            'kode_produk' => 'BRG-001',
            'category_id' => $catSembako->id,
            'nama_produk' => 'Beras Pandan Wangi 5kg',
            'harga_beli'  => 64000,
            'harga_jual'  => 72000,
            'stok'        => 25,
            'satuan'      => 'Karung',
        ]);

        $p2 = Product::create([
            'kode_produk' => 'BRG-002',
            'category_id' => $catSembako->id,
            'nama_produk' => 'Minyak Goreng Bimoli 2L',
            'harga_beli'  => 31000,
            'harga_jual'  => 35500,
            'stok'        => 30,
            'satuan'      => 'Pouch',
        ]);

        $p3 = Product::create([
            'kode_produk' => 'BRG-003',
            'category_id' => $catSembako->id,
            'nama_produk' => 'Gula Pasir Gulaku 1kg',
            'harga_beli'  => 15000,
            'harga_jual'  => 17500,
            'stok'        => 40,
            'satuan'      => 'Bungkus',
        ]);

        $p4 = Product::create([
            'kode_produk' => 'BRG-004',
            'category_id' => $catMinuman->id,
            'nama_produk' => 'Teh Botol Sosro 450ml',
            'harga_beli'  => 4200,
            'harga_jual'  => 6000,
            'stok'        => 60,
            'satuan'      => 'Botol',
        ]);

        $p5 = Product::create([
            'kode_produk' => 'BRG-005',
            'category_id' => $catMinuman->id,
            'nama_produk' => 'Air Mineral Le Minerale 600ml',
            'harga_beli'  => 2500,
            'harga_jual'  => 4000,
            'stok'        => 80,
            'satuan'      => 'Botol',
        ]);

        $p6 = Product::create([
            'kode_produk' => 'BRG-006',
            'category_id' => $catSnack->id,
            'nama_produk' => 'Indomie Goreng Original',
            'harga_beli'  => 2700,
            'harga_jual'  => 3500,
            'stok'        => 120,
            'satuan'      => 'Bungkus',
        ]);

        $p7 = Product::create([
            'kode_produk' => 'BRG-007',
            'category_id' => $catRumah->id,
            'nama_produk' => 'Detergen Rinso Anti Noda 770g',
            'harga_beli'  => 18500,
            'harga_jual'  => 22000,
            'stok'        => 18,
            'satuan'      => 'Bungkus',
        ]);

        // 4. Contoh Transaksi Awal
        $trx = Transaction::create([
            'kode_transaksi'    => 'TRX-' . date('Ymd') . '-001',
            'user_id'           => $kasir->id,
            'tanggal_transaksi' => now(),
            'total_harga'       => 113500,
            'bayar'             => 120000,
            'kembalian'         => 6500,
            'metode_pembayaran' => 'Tunai',
        ]);

        TransactionDetail::create([
            'transaction_id' => $trx->id,
            'product_id'     => $p1->id,
            'qty'            => 1,
            'harga_satuan'   => 72000,
            'subtotal'       => 72000,
        ]);

        TransactionDetail::create([
            'transaction_id' => $trx->id,
            'product_id'     => $p2->id,
            'qty'            => 1,
            'harga_satuan'   => 35500,
            'subtotal'       => 35500,
        ]);

        TransactionDetail::create([
            'transaction_id' => $trx->id,
            'product_id'     => $p4->id,
            'qty'            => 1,
            'harga_satuan'   => 6000,
            'subtotal'       => 6000,
        ]);
    }
}