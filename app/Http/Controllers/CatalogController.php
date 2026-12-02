<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q'));
        $village = (string) $request->input('village');
        $category = (string) $request->input('category');
        $status = (string) $request->input('status');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');

        $query = Kos::query()
            ->whereNotNull('verified_at')
            ->with('owner')
            ->withMin('kamar', 'price')
            ->withCount([
                'kamar',
                'kamar as kamar_kosong_count' => fn ($q) => $q->where('status', 'kosong'),
            ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($village !== '') {
            $query->where('village', $village);
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        if ($status === 'kosong') {
            $query->whereHas('kamar', fn ($q) => $q->where('status', 'kosong'));
        } elseif ($status === 'terisi') {
            $query->whereHas('kamar', fn ($q) => $q->where('status', 'terisi'));
        } elseif ($status === 'belum') {
            $query->doesntHave('kamar');
        }

        if (is_numeric($minPrice)) {
            $query->whereHas('kamar', fn ($q) => $q->where('price', '>=', (int) $minPrice));
        }

        if (is_numeric($maxPrice)) {
            $query->whereHas('kamar', fn ($q) => $q->where('price', '<=', (int) $maxPrice));
        }

        $kos = $query->latest()->paginate(9)->withQueryString();

        $villages = Kos::query()
            ->whereNotNull('verified_at')
            ->select('village')
            ->distinct()
            ->orderBy('village')
            ->pluck('village');

        return view('katalog.index', compact('kos', 'villages', 'search', 'village', 'category', 'status', 'minPrice', 'maxPrice'));
    }

    public function show(Kos $kos)
    {
        $allowed = $kos->isVerified()
            || (auth()->check() && (auth()->user()->isAdmin() || $kos->owner_id === auth()->id()));

        abort_unless($allowed, 404);

        $kos->load(['owner', 'kamar' => fn ($q) => $q->orderBy('number')]);

        return view('katalog.show', compact('kos'));
    }
}
