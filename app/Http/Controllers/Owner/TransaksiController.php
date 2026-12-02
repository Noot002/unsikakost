<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransaksiRequest;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->input('status');
        $jenis = (string) $request->input('jenis');

        $transaksi = Transaksi::whereHas('kamar.kos', fn ($q) => $q->where('owner_id', auth()->id()))
            ->with(['penghuni', 'kamar.kos'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($jenis !== '', fn ($q) => $q->where('jenis', $jenis))
            ->latest('periode')
            ->paginate(10)
            ->withQueryString();

        return view('pemilik.transaksi.index', compact('transaksi', 'status', 'jenis'));
    }

    public function create()
    {
        return view('pemilik.transaksi.form', [
            'transaksi' => new Transaksi,
            'penghuni' => $this->penghuniOptions(),
            'kamar' => $this->kamarOptions(),
        ]);
    }

    public function store(TransaksiRequest $request)
    {
        $data = $this->prepare($request->validated());
        $data['status'] = 'pending';
        $data['paid_at'] = null;

        Transaksi::create($data);

        return redirect()->route('pemilik.transaksi.index')
            ->with('status', 'Transaksi ditambahkan.');
    }

    public function edit(Transaksi $transaksi)
    {
        Gate::authorize('update', $transaksi);

        return view('pemilik.transaksi.form', [
            'transaksi' => $transaksi,
            'penghuni' => $this->penghuniOptions(),
            'kamar' => $this->kamarOptions(),
        ]);
    }

    public function update(TransaksiRequest $request, Transaksi $transaksi)
    {
        Gate::authorize('update', $transaksi);

        $transaksi->update($this->prepare($request->validated()));

        return redirect()->route('pemilik.transaksi.index')
            ->with('status', 'Transaksi diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        Gate::authorize('delete', $transaksi);

        $transaksi->delete();

        return redirect()->route('pemilik.transaksi.index')
            ->with('status', 'Transaksi dihapus.');
    }

    public function lunas(Transaksi $transaksi)
    {
        Gate::authorize('update', $transaksi);

        if ($transaksi->status === 'pending') {
            $transaksi->update([
                'status' => 'lunas',
                'paid_at' => now(),
            ]);
        }

        return back()->with('status', 'Transaksi ditandai lunas.');
    }

    private function prepare(array $data): array
    {
        $kamar = Kamar::whereHas('kos', fn ($q) => $q->where('owner_id', auth()->id()))
            ->findOrFail($data['kamar_id']);

        Penghuni::whereHas('kamar.kos', fn ($q) => $q->where('owner_id', auth()->id()))
            ->findOrFail($data['penghuni_id']);

        if ($data['jenis'] === 'sewa') {
            if ($kamar->price === null) {
                throw ValidationException::withMessages([
                    'kamar_id' => 'Harga kamar belum diisi.',
                ]);
            }

            $data['amount'] = $kamar->price * (int) $data['durasi_bulan'];
        } else {
            $data['durasi_bulan'] = null;
        }

        return $data;
    }

    private function penghuniOptions()
    {
        return Penghuni::whereHas('kamar.kos', fn ($q) => $q->where('owner_id', auth()->id()))
            ->with('kamar')
            ->orderBy('name')
            ->get();
    }

    private function kamarOptions()
    {
        return Kamar::whereHas('kos', fn ($q) => $q->where('owner_id', auth()->id()))
            ->with('kos')
            ->orderBy('kos_id')
            ->orderBy('number')
            ->get();
    }
}
