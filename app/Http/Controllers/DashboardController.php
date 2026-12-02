<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.verifikasi.index'),
            'pemilik' => redirect()->route('pemilik.dashboard'),
            default => redirect()->route('riwayat.index'),
        };
    }
}
