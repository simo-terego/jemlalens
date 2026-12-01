<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Simo\Marketplace\Repositories\ProductPromotionSettingRepository;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Product\Repositories\ProductRepository;

/**
 * Admin management of per-product promotion flags: free-gift eligibility,
 * FBT bundles, daily deals, Buy-2 terms and low-stock badges.
 */
class PromotionController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected ProductRepository $productRepository,
        protected ProductPromotionSettingRepository $settingsRepository
    ) {}

    /**
     * List products with their promotion settings, newest first.
     */
    public function index(Request $request)
    {
        $query = $this->productRepository->scopeQuery(function ($query) use ($request) {
            $query->orderByDesc('id');

            if ($request->filled('q')) {
                $query->where('sku', 'like', '%'.$request->input('q').'%');
            }

            return $query;
        });

        $products = $query->paginate(15)->withQueryString();

        $settings = $this->settingsRepository->findByProductIds(
            $products->pluck('id')->all()
        );

        return view('marketplace::admin.promotions.index', [
            'products' => $products,
            'settings' => $settings,
        ]);
    }

    /**
     * Edit the promotion settings of one product.
     */
    public function edit(int $id)
    {
        $product = $this->productRepository->findOrFail($id);

        $settings = $this->settingsRepository->findByProductId($id);

        return view('marketplace::admin.promotions.edit', [
            'product' => $product,
            'settings' => $settings,
        ]);
    }

    /**
     * Save the promotion settings of one product.
     */
    public function update(Request $request, int $id)
    {
        $product = $this->productRepository->findOrFail($id);

        $data = $request->validate([
            'eligible_as_gift' => 'nullable|boolean',
            'gift_tier_1' => 'nullable|boolean',
            'gift_tier_2' => 'nullable|boolean',
            'show_fbt' => 'nullable|boolean',
            'in_daily_deal' => 'nullable|boolean',
            'buy_two_enabled' => 'nullable|boolean',
            'buy_two_custom_terms' => 'nullable|boolean',
            'low_stock_badge' => 'nullable|boolean',
            'free_delivery_eligible' => 'nullable|boolean',
            'coupon_tier_eligible' => 'nullable|boolean',
            'fbt_complementary' => 'nullable|string|max:255',
            'buy_two_group_size' => 'nullable|integer|min:2|max:10',
            'buy_two_percent_off' => 'nullable|integer|min:0|max:100',
            'buy_two_max_price' => 'nullable|numeric|min:0',
            'deal_ends_at' => 'nullable|date',
            'deal_limit' => 'nullable|integer|min:1',
        ]);

        $flags = [
            'eligible_as_gift',
            'gift_tier_1',
            'gift_tier_2',
            'show_fbt',
            'in_daily_deal',
            'buy_two_enabled',
            'buy_two_custom_terms',
            'low_stock_badge',
            'free_delivery_eligible',
            'coupon_tier_eligible',
        ];

        foreach ($flags as $flag) {
            $data[$flag] = $request->boolean($flag);
        }

        $complementary = array_values(array_filter(array_map(
            'intval',
            explode(',', (string) ($data['fbt_complementary'] ?? ''))
        )));

        $data['fbt_complementary'] = $complementary ?: null;

        $existing = $this->settingsRepository->findByProductId($product->id);

        if ($existing) {
            $this->settingsRepository->update($data, $existing->id);
        } else {
            $data['product_id'] = $product->id;
            $this->settingsRepository->create($data);
        }

        return redirect()->route('admin.marketplace.promotions.index')
            ->with('success', trans('marketplace::promotions.flash.settings_saved'));
    }
}
