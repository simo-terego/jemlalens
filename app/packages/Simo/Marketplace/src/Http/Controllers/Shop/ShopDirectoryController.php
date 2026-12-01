<?php

namespace Simo\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Simo\Marketplace\Models\Seller;
use Simo\Marketplace\Repositories\SellerRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Shop\Http\Controllers\Controller;

class ShopDirectoryController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected SellerRepository $sellerRepository,
        protected ProductRepository $productRepository
    ) {}

    /**
     * Public directory of approved sellers, 12 per page, with an
     * optional case-insensitive shop-name search.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $sellers = $this->sellerRepository
            ->scopeQuery(function ($query) use ($search) {
                $query = $query->where('status', Seller::STATUS_APPROVED)->orderBy('shop_name');

                if ($search !== '') {
                    $query = $query->where(function ($scope) use ($search) {
                        $scope->where('shop_name', 'like', '%'.$search.'%')
                            ->orWhere('slug', 'like', '%'.$search.'%');
                    });
                }

                return $query;
            })
            ->paginate(12);

        $productCounts = $sellers->isNotEmpty()
            ? $this->productRepository
                ->findWhereIn('seller_id', $sellers->pluck('id')->all())
                ->groupBy('seller_id')
                ->map->count()
            : collect();

        return view('marketplace::shop.shops', [
            'sellers' => $sellers,
            'productCounts' => $productCounts,
            'search' => $search,
        ]);
    }
}
