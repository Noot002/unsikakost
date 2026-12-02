<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\KamarRequest;
use App\Models\Kamar;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class KamarController extends Controller
{
    public function index(Kos $kos)
    {
        Gate::authorize('update', $kos);

        $status = (string) request('status');

        $kamar = $kos->kamar()
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderBy('number')
            ->paginate(10)
            ->withQueryString();

        return view('pemilik.kamar.index', compact('kos', 'kamar', 'status'));
    }

    public function create(Kos $kos)
    {
        Gate::authorize('update', $kos);

        return view('pemilik.kamar.form', ['kos' => $kos, 'kamar' => new Kamar]);
    }

    public function store(KamarRequest $request, Kos $kos)
    {
        Gate::authorize('update', $kos);

        $kos->kamar()->create($request->validated());

        return redirect()->route('pemilik.kos.kamar.index', $kos)
            ->with('status', 'Kamar ditambahkan.');
    }

    public function edit(Kos $kos, Kamar $kamar)
    {
        $this->ensureBelongs($kos, $kamar);
        Gate::authorize('update', $kamar);

        return view('pemilik.kamar.form', compact('kos', 'kamar'));
    }

    public function update(KamarRequest $request, Kos $kos, Kamar $kamar)
    {
        $this->ensureBelongs($kos, $kamar);
        Gate::authorize('update', $kamar);

        $kamar->update($request->validated());

        return redirect()->route('pemilik.kos.kamar.index', $kos)
            ->with('status', 'Kamar diperbarui.');
    }

    public function destroy(Kos $kos, Kamar $kamar)
    {
        $this->ensureBelongs($kos, $kamar);
        Gate::authorize('delete', $kamar);

        $kamar->delete();

        return redirect()->route('pemilik.kos.kamar.index', $kos)
            ->with('status', 'Kamar dihapus.');
    }

    public function status(Request $request, Kos $kos, Kamar $kamar)
    {
        $this->ensureBelongs($kos, $kamar);
        Gate::authorize('update', $kamar);

        $data = $request->validate([
            'status' => ['required', Rule::in(['kosong', 'terisi', 'tidak_tersedia'])],
        ]);

        $kamar->update($data);

        return back()->with('status', 'Status kamar diperbarui.');
    }

    private function ensureBelongs(Kos $kos, Kamar $kamar): void
    {
        abort_unless($kamar->kos_id === $kos->id, 404);
    }
}
