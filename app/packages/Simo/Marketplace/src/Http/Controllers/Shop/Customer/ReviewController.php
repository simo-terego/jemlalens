<?php

namespace Simo\Marketplace\Http\Controllers\Shop\Customer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Webkul\Product\Models\ProductReviewProxy;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Http\Controllers\Controller;

/**
 * Post-purchase reviews: a customer may review a product only when one
 * of their (non-cancelled) orders contains it. Verified-purchase reviews
 * are published immediately.
 */
class ReviewController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected ProductRepository $productRepository
    ) {}

    /**
     * Store a review for a purchased product.
     */
    public function store(Request $request)
    {
        $customer = auth('customer')->user();

        $request->validate([
            'product_id' => 'required|integer|min:1',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'required|string|max:2000',
        ]);

        $productId = (int) $request->input('product_id');

        $purchased = DB::table('orders')
            ->join('order_items', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.customer_id', $customer->id)
            ->where('orders.status', '!=', 'canceled')
            ->where('order_items.product_id', $productId)
            ->exists();

        if (! $purchased) {
            return redirect()->back()->with('error', trans('marketplace::customer.reviews_flash.you_can_only_review'));
        }

        $already = ProductReviewProxy::modelClass()::query()
            ->where('product_id', $productId)
            ->where('customer_id', $customer->id)
            ->exists();

        if ($already) {
            return redirect()->back()->with('error', trans('marketplace::customer.reviews_flash.you_have_already_reviewed'));
        }

        $product = $this->productRepository->findOrFail($productId);

        ProductReviewProxy::modelClass()::create([
            'comment' => $request->input('comment'),
            'title' => $request->input('title'),
            'rating' => (int) $request->input('rating'),
            'status' => 'approved',
            'product_id' => $productId,
            'customer_id' => $customer->id,
            'name' => $customer->first_name.' '.$customer->last_name,
        ]);

        return redirect()->route('shop.marketplace.customer.dashboard.index')
            ->with('success', trans('marketplace::customer.reviews_flash.thank_you_your_review', ['name' => $product->name]));
    }
}
