<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class RiwayatController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::whereHas('penghuni', fn ($q) => $q->where('user_id', auth()->id()))
            ->with(['kamar.kos'])
            ->latest('periode')
            ->paginate(10);

        return view('riwayat.index', compact('transaksi'));
    }
}
