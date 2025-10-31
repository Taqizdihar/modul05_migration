<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class DetailPesananController extends Controller {
    public function index() {
        if (DetailPesanan::count() == 0) {
            $pesanan = Pesanan::first();
            $produk = Produk::first();

            DetailPesanan::create([
                'pesanan_id' => $pesanan->id,
                'produk_id' => $produk->id,
                'jumlah' => 2,
                'harga_satuan' => $produk->harga,
                'subtotal' => $produk->harga * 2
            ]);
        }

        $details = DetailPesanan::with(['pesanan', 'produk'])->get();
        return view('detail_pesanan', compact('details'));
    }
}