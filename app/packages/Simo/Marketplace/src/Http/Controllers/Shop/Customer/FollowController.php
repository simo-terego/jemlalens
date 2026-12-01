<?php

namespace Simo\Marketplace\Http\Controllers\Shop\Customer;

use Simo\Marketplace\Models\Seller;
use Simo\Marketplace\Repositories\SellerFollowRepository;
use Webkul\Shop\Http\Controllers\Controller;

/**
 * Follow / unfollow favourite sellers.
 */
class FollowController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected SellerFollowRepository $sellerFollowRepository
    ) {}

    /**
     * List the sellers the customer follows.
     */
    public function index()
    {
        $customer = auth('customer')->user();

        $follows = $this->sellerFollowRepository
            ->scopeQuery(fn ($query) => $query->with('seller')->where('customer_id', $customer->id)->orderByDesc('id'))
            ->paginate(10);

        return view('marketplace::customer.follows.index', [
            'customer' => $customer,
            'follows' => $follows,
        ]);
    }

    /**
     * Toggle following a seller. Guests are sent to the customer login.
     */
    public function toggle(int $sellerId)
    {
        $customer = auth('customer')->user();

        if (! $customer) {
            return redirect()->route('shop.customer.session.index')
                ->with('warning', trans('marketplace::customer.follows_flash.login_to_follow'));
        }

        Seller::query()->where('id', $sellerId)->where('status', 'approved')->firstOrFail();

        $existing = $this->sellerFollowRepository->findOneWhere([
            'customer_id' => $customer->id,
            'seller_id' => $sellerId,
        ]);

        if ($existing) {
            $this->sellerFollowRepository->delete($existing->id);

            return redirect()->back()->with('success', trans('marketplace::customer.follows_flash.seller_unfollowed'));
        }

        $this->sellerFollowRepository->create([
            'customer_id' => $customer->id,
            'seller_id' => $sellerId,
        ]);

        return redirect()->back()->with('success', trans('marketplace::customer.follows_flash.seller_followed_new_products'));
    }
}
