<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\PenghuniRequest;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class PenghuniController extends Controller
{
    public function index()
    {
        $penghuni = Penghuni::whereHas('kamar.kos', fn ($q) => $q->where('owner_id', auth()->id()))
            ->with(['kamar.kos', 'user'])
            ->latest()
            ->paginate(10);

        return view('pemilik.penghuni.index', compact('penghuni'));
    }

    public function create()
    {
        return view('pemilik.penghuni.form', [
            'penghuni' => new Penghuni,
            'kamar' => $this->kamarOptions(),
            'mahasiswa' => $this->mahasiswaOptions(),
        ]);
    }

    public function store(PenghuniRequest $request)
    {
        $data = $request->validated();
        $this->ensureKamarOwnership($data['kamar_id']);

        Penghuni::create($data);

        return redirect()->route('pemilik.penghuni.index')
            ->with('status', 'Penghuni ditambahkan.');
    }

    public function edit(Penghuni $penghuni)
    {
        Gate::authorize('update', $penghuni);

        return view('pemilik.penghuni.form', [
            'penghuni' => $penghuni,
            'kamar' => $this->kamarOptions(),
            'mahasiswa' => $this->mahasiswaOptions(),
        ]);
    }

    public function update(PenghuniRequest $request, Penghuni $penghuni)
    {
        Gate::authorize('update', $penghuni);

        $data = $request->validated();
        $this->ensureKamarOwnership($data['kamar_id']);

        $penghuni->update($data);

        return redirect()->route('pemilik.penghuni.index')
            ->with('status', 'Data penghuni diperbarui.');
    }

    public function destroy(Penghuni $penghuni)
    {
        Gate::authorize('delete', $penghuni);

        $penghuni->delete();

        return redirect()->route('pemilik.penghuni.index')
            ->with('status', 'Penghuni dihapus.');
    }

    private function kamarOptions()
    {
        return Kamar::whereHas('kos', fn ($q) => $q->where('owner_id', auth()->id()))
            ->with('kos')
            ->orderBy('kos_id')
            ->orderBy('number')
            ->get();
    }

    private function mahasiswaOptions()
    {
        return User::where('role', 'mahasiswa')->orderBy('name')->get();
    }

    private function ensureKamarOwnership(int $kamarId): void
    {
        Kamar::whereHas('kos', fn ($q) => $q->where('owner_id', auth()->id()))
            ->findOrFail($kamarId);
    }
}
