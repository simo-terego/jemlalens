<?php

namespace Simo\JemlaLens\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Simo\JemlaLens\Models\GuaranteedOrder;
use Simo\JemlaLens\Models\WholesaleOffer;
use Webkul\Shop\Http\Controllers\Controller;

class GuaranteedOrderController extends Controller
{
    /**
     * Place a guaranteed order for an offer. Buyer name + phone + qty
     * only — no account needed. Handling fee is a fixed 20 MAD.
     */
    public function store(Request $request, int $offerId)
    {
        $offer = WholesaleOffer::query()->with('supplier')->findOrFail($offerId);

        $request->validate([
            'buyer_name' => 'required|string|max:255',
            'buyer_phone' => 'required|string|max:30',
            'qty' => 'required|integer|min:'.$offer->min_qty,
        ], [
            'qty.min' => trans('jemlalens::app.order.qty_below_min', ['min' => $offer->min_qty]),
        ]);

        $qty = (int) $request->input('qty');

        if ($qty > $offer->stock_qty) {
            return back()->withInput()->withErrors([
                'qty' => trans('jemlalens::app.order.qty_above_stock', ['stock' => $offer->stock_qty]),
            ]);
        }

        $order = DB::transaction(function () use ($request, $offer, $qty) {
            $order = GuaranteedOrder::create([
                'reference' => GuaranteedOrder::generateReference(),
                'buyer_name' => $request->input('buyer_name'),
                'buyer_phone' => $request->input('buyer_phone'),
                'offer_id' => $offer->id,
                'supplier_id' => $offer->supplier_id,
                'qty' => $qty,
                'unit_price' => $offer->wholesale_price,
                'handling_fee' => GuaranteedOrder::HANDLING_FEE,
                'total' => GuaranteedOrder::calculateTotal($qty, (float) $offer->wholesale_price),
                'status' => GuaranteedOrder::STATUS_PENDING,
            ]);

            $offer->decrement('stock_qty', $qty);

            return $order;
        });

        return redirect()->route('shop.jemlalens.guaranteed-orders.show', [
            'reference' => $order->reference,
        ]);
    }

    /**
     * Confirmation page with the order reference and status timeline.
     */
    public function show(string $reference)
    {
        $order = GuaranteedOrder::query()
            ->with(['offer', 'supplier'])
            ->where('reference', $reference)
            ->firstOrFail();

        return view('jemlalens::shop.jemlalens.guaranteed-orders.show', [
            'order' => $order,
        ]);
    }
}
