<?php

namespace Simo\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Simo\Marketplace\Support\Promotions\PromotionEngine;
use Simo\Marketplace\Support\Promotions\PromotionSettings;
use Webkul\Checkout\Facades\Cart;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Http\Controllers\Controller;

/**
 * Storefront promotion actions: pick or remove a free gift, and add a
 * frequently-bought-together bundle to the cart.
 */
class PromotionController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected ProductRepository $productRepository,
        protected PromotionEngine $engine
    ) {}

    /**
     * Pick a free gift for the current cart tier. The gift product is
     * added to the cart when it is not already there; the discount itself
     * is applied by the cart listener at totals collection time.
     */
    public function pickGift(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
        ]);

        $cart = Cart::getCart();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('shop.checkout.cart.index')
                ->with('error', trans('marketplace::promotions.flash.cart_empty'));
        }

        $options = collect($this->engine->giftOptions($cart, 30))
            ->firstWhere(fn ($option) => (int) $option['product']->id === (int) $data['product_id']);

        if (! $options) {
            return redirect()->route('shop.checkout.cart.index')
                ->with('error', trans('marketplace::promotions.flash.gift_not_available'));
        }

        $product = $options['product'];

        if (! $cart->items->firstWhere('product_id', $product->id)) {
            $result = Cart::addProduct($product, [
                'product_id' => $product->id,
                'quantity' => 1,
            ]);

            if ($result instanceof \Exception) {
                return redirect()->route('shop.checkout.cart.index')
                    ->with('error', $result->getMessage());
            }
        }

        session([PromotionSettings::GIFT_SESSION_KEY => (int) $product->id]);

        Cart::collectTotals();

        return redirect()->route('shop.checkout.cart.index')
            ->with('success', trans('marketplace::promotions.flash.gift_added'));
    }

    /**
     * Remove the picked free gift from the cart.
     */
    public function removeGift()
    {
        session()->forget(PromotionSettings::GIFT_SESSION_KEY);

        Cart::collectTotals();

        return redirect()->route('shop.checkout.cart.index')
            ->with('success', trans('marketplace::promotions.flash.gift_removed'));
    }

    /**
     * Add a full frequently-bought-together bundle to the cart.
     */
    public function addBundle(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
        ]);

        $fbt = $this->engine->fbtFor((int) $data['product_id']);

        if (empty($fbt['products'])) {
            return redirect()->back()
                ->with('error', trans('marketplace::promotions.flash.bundle_not_available'));
        }

        $main = $this->productRepository->find((int) $data['product_id']);

        $products = array_merge($main ? [$main] : [], $fbt['products']);

        foreach ($products as $product) {
            $cart = Cart::getCart();

            if ($cart && $cart->items->firstWhere('product_id', $product->id)) {
                continue;
            }

            $result = Cart::addProduct($product, [
                'product_id' => $product->id,
                'quantity' => 1,
            ]);

            if ($result instanceof \Exception) {
                return redirect()->route('shop.checkout.cart.index')
                    ->with('error', $result->getMessage());
            }
        }

        Cart::collectTotals();

        return redirect()->route('shop.checkout.cart.index')
            ->with('success', trans('marketplace::promotions.flash.bundle_added'));
    }
}
