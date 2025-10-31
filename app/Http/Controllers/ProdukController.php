<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller {
    public function index() {
        if (Produk::count() == 0) {
            Produk::create([
                'nama' => 'Buku Cerita Islami',
                'harga' => 45000,
                'stok' => 100,
                'deskripsi' => 'Buku cerita islami untuk anak-anak.'
            ]);
            Produk::create([
                'nama' => 'Komik Anak Muslim',
                'harga' => 55000,
                'stok' => 80,
                'deskripsi' => 'Komik menarik dengan nilai-nilai islami.'
            ]);
        }

        $produks = Produk::all();
        return view('produk', compact('produks'));
    }
}
