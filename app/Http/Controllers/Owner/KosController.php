<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\KosRequest;
use App\Models\Kos;
use Illuminate\Support\Facades\Gate;

class KosController extends Controller
{
    public function index()
    {
        $kos = Kos::where('owner_id', auth()->id())
            ->withCount('kamar')
            ->latest()
            ->paginate(10);

        return view('pemilik.kos.index', compact('kos'));
    }

    public function create()
    {
        Gate::authorize('create', Kos::class);

        return view('pemilik.kos.form', ['kos' => new Kos]);
    }

    public function store(KosRequest $request)
    {
        Gate::authorize('create', Kos::class);

        $kos = Kos::create($request->validated() + [
            'owner_id' => auth()->id(),
        ]);

        return redirect()->route('pemilik.kos.index')
            ->with('status', "Kos {$kos->name} ditambahkan dan menunggu verifikasi admin.");
    }

    public function edit(Kos $kos)
    {
        Gate::authorize('update', $kos);

        return view('pemilik.kos.form', compact('kos'));
    }

    public function update(KosRequest $request, Kos $kos)
    {
        Gate::authorize('update', $kos);

        $kos->update($request->validated());

        return redirect()->route('pemilik.kos.index')
            ->with('status', 'Data kos diperbarui.');
    }

    public function destroy(Kos $kos)
    {
        Gate::authorize('delete', $kos);

        $kos->delete();

        return redirect()->route('pemilik.kos.index')
            ->with('status', 'Kos dihapus.');
    }
}
