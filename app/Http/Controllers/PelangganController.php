<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller {

    public function index() {
        if (Pelanggan::count() == 0) {
            Pelanggan::create([
                'nama' => 'Ahmad Yusuf',
                'alamat' => 'Jl. Kenanga No. 21, Bandung',
                'email' => 'ahmad@example.com',
                'no_telepon' => '081234567890'
            ]);
        }

        $pelanggans = Pelanggan::all();
        return view('pelanggan', compact('pelanggans'));
    }
}
