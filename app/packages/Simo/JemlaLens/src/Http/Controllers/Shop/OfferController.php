<?php

namespace Simo\JemlaLens\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Simo\JemlaLens\Models\Supplier;
use Simo\JemlaLens\Models\WholesaleOffer;
use Webkul\Shop\Http\Controllers\Controller;

class OfferController extends Controller
{
    /**
     * Public wholesale offers list, with text / city / min-qty filters.
     */
    public function index(Request $request)
    {
        $query = WholesaleOffer::query()
            ->with('supplier')
            ->where('status', WholesaleOffer::STATUS_ACTIVE);

        if ($request->filled('q')) {
            $term = '%'.$request->input('q').'%';
            $query->where(function ($offers) use ($term) {
                $offers->where('name', 'like', $term)
                    ->orWhere('name_fr', 'like', $term)
                    ->orWhere('name_ar', 'like', $term);
            });
        }

        if ($request->filled('city')) {
            $query->whereHas('supplier', function ($suppliers) use ($request) {
                $suppliers->where('city', $request->input('city'));
            });
        }

        if ($request->filled('min_qty') && is_numeric($request->input('min_qty'))) {
            $query->where('min_qty', '<=', (int) $request->input('min_qty'));
        }

        $offers = $query->orderBy('wholesale_price')->paginate(24);

        $cities = Supplier::query()->whereNotNull('city')->distinct()->orderBy('city')->pluck('city');

        return view('jemlalens::shop.jemlalens.offers.index', [
            'offers' => $offers,
            'cities' => $cities,
            'filters' => $request->only(['q', 'city', 'min_qty']),
        ]);
    }

    /**
     * Public offer page with the guaranteed-order form.
     */
    public function show(int $id)
    {
        $offer = WholesaleOffer::query()->with('supplier')->findOrFail($id);

        return view('jemlalens::shop.jemlalens.offers.show', [
            'offer' => $offer,
        ]);
    }
}
