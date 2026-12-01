<?php

namespace Simo\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Webkul\Sales\Models\Order;
use Webkul\Shop\Http\Controllers\Controller;

/**
 * Guest order-status lookup by order number and email. No account needed.
 */
class GuestOrderController extends Controller
{
    /**
     * Show the lookup form.
     */
    public function show()
    {
        return view('marketplace::shop.guest-order.show', ['order' => null]);
    }

    /**
     * Look up an order by its increment id and the buyer's email.
     */
    public function lookup(Request $request)
    {
        $request->validate([
            'increment_id' => 'required|string|max:50',
            'email' => 'required|email|max:255',
        ]);

        $order = Order::query()
            ->with(['items', 'addresses'])
            ->where('increment_id', $request->input('increment_id'))
            ->where('customer_email', $request->input('email'))
            ->first();

        if (! $order) {
            return view('marketplace::shop.guest-order.show', [
                'order' => null,
                'error' => 'No order matches that order number and email. Check both and try again.',
            ]);
        }

        return view('marketplace::shop.guest-order.show', [
            'order' => $order,
            'error' => null,
        ]);
    }
}
