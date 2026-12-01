<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Simo\Marketplace\Repositories\SellerCouponRepository;
use Webkul\Admin\Http\Controllers\Controller;

class CouponController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected SellerCouponRepository $sellerCouponRepository
    ) {}

    /**
     * List every seller coupon, newest first, paginated.
     */
    public function index()
    {
        $coupons = $this->sellerCouponRepository
            ->with(['seller', 'products', 'cartRule'])
            ->scopeQuery(fn ($query) => $query->orderByDesc('id'))
            ->paginate(20);

        return view('marketplace::admin.coupons.index', [
            'coupons' => $coupons,
        ]);
    }
}
