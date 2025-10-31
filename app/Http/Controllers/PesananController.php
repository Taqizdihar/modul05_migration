<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PesananController extends Controller {

    public function index() {
        if (Pesanan::count() == 0) {
            $pelanggan = Pelanggan::first();
            Pesanan::create([
                'tanggal_pesan' => now(),
                'pelanggan_id' => $pelanggan->id,
                'total_harga' => 150000,
                'status' => 'diproses'
            ]);
        }

        $pesanans = Pesanan::with('pelanggan')->get();
        return view('pesanan', compact('pesanans'));
    }
}
