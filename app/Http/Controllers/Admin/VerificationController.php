<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kos;

class VerificationController extends Controller
{
    public function index()
    {
        $pending = Kos::whereNull('verified_at')
            ->with('owner')
            ->latest()
            ->paginate(10);

        $verifiedCount = Kos::whereNotNull('verified_at')->count();

        return view('admin.verifikasi.index', compact('pending', 'verifiedCount'));
    }

    public function approve(Kos $kos)
    {
        $kos->update(['verified_at' => now()]);

        return back()->with('status', "Kos {$kos->name} diverifikasi.");
    }
}
