<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $kosIds = Kos::where('owner_id', $user->id)->pluck('id');

        $stats = [
            'kos' => $kosIds->count(),
            'kamar' => Kamar::whereIn('kos_id', $kosIds)->count(),
            'kosong' => Kamar::whereIn('kos_id', $kosIds)->where('status', 'kosong')->count(),
            'terisi' => Kamar::whereIn('kos_id', $kosIds)->where('status', 'terisi')->count(),
        ];

        $pemasukan = Transaksi::where('status', 'lunas')
            ->whereHas('kamar', fn ($q) => $q->whereIn('kos_id', $kosIds))
            ->sum('amount');

        $pending = Transaksi::where('status', 'pending')
            ->whereHas('kamar', fn ($q) => $q->whereIn('kos_id', $kosIds))
            ->count();

        $recent = Transaksi::whereHas('kamar', fn ($q) => $q->whereIn('kos_id', $kosIds))
            ->with(['penghuni', 'kamar.kos'])
            ->latest('periode')
            ->limit(6)
            ->get();

        return view('pemilik.dashboard', compact('stats', 'pemasukan', 'pending', 'recent'));
    }
}
