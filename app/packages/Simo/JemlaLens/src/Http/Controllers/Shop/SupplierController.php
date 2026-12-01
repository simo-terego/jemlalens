<?php

namespace Simo\JemlaLens\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Simo\JemlaLens\Models\Supplier;
use Webkul\Shop\Http\Controllers\Controller;

class SupplierController extends Controller
{
    /**
     * Public supplier directory, with city / type / min-qty filters.
     */
    public function index(Request $request)
    {
        $query = Supplier::query()->withCount('activeOffers');

        if ($request->filled('city')) {
            $query->where('city', $request->input('city'));
        }

        if ($request->filled('type') && in_array($request->input('type'), Supplier::TYPES, true)) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('min_qty') && is_numeric($request->input('min_qty'))) {
            $minQty = (int) $request->input('min_qty');
            $query->whereHas('activeOffers', function ($offers) use ($minQty) {
                $offers->where('min_qty', '<=', $minQty);
            });
        }

        $suppliers = $query->orderByDesc('verified')->orderBy('name')->paginate(24);

        $cities = Supplier::query()->whereNotNull('city')->distinct()->orderBy('city')->pluck('city');

        return view('jemlalens::shop.jemlalens.suppliers.index', [
            'suppliers' => $suppliers,
            'cities' => $cities,
            'filters' => $request->only(['city', 'type', 'min_qty']),
        ]);
    }

    /**
     * Public supplier profile: verified badge, city, offers, rating.
     */
    public function show(string $slug)
    {
        $supplier = Supplier::query()
            ->with(['activeOffers' => fn ($offers) => $offers->orderBy('wholesale_price'), 'reviews'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('jemlalens::shop.jemlalens.suppliers.show', [
            'supplier' => $supplier,
            'offers' => $supplier->activeOffers,
            'reviews' => $supplier->reviews()->latest()->take(10)->get(),
        ]);
    }
}
