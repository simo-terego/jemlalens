<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Simo\Marketplace\DataGrids\SellerDataGrid;
use Simo\Marketplace\Models\Seller;
use Simo\Marketplace\Repositories\SellerRepository;
use Simo\Marketplace\Support\Marketplace;
use Simo\Marketplace\Support\SellerNotifications;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Product\Repositories\ProductFlatRepository;
use Webkul\Product\Repositories\ProductRepository;

class SellerController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected SellerRepository $sellerRepository,
        protected ProductRepository $productRepository,
        protected ProductFlatRepository $productFlatRepository
    ) {}

    /**
     * List all sellers.
     */
    public function index()
    {
        if (request()->ajax()) {
            return datagrid(SellerDataGrid::class)->process();
        }

        return view('marketplace::admin.sellers.index');
    }

    /**
     * Show the seller creation form.
     */
    public function create()
    {
        return view('marketplace::admin.sellers.create');
    }

    /**
     * Store a seller created by the administrator.
     */
    public function store(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255',
            'slug' => [
                'required',
                'alpha_dash',
                'max:100',
                Rule::notIn(Seller::RESERVED_SLUGS),
                Rule::unique('sellers', 'slug'),
            ],
            'email' => 'required|email|unique:sellers,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:8|confirmed',
            'description' => 'nullable|string|max:1000',
            'status' => ['required', Rule::in(Seller::STATUSES)],
            'commission_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        $this->sellerRepository->create([
            'shop_name' => $request->input('shop_name'),
            'slug' => $request->input('slug'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->input('password')),
            'description' => $request->input('description'),
            'status' => $request->input('status'),
            'commission_rate' => $request->input('commission_rate') ?: null,
        ]);

        return redirect()->route('admin.marketplace.sellers.index')
            ->with('success', trans('marketplace::sellers.flash.seller_created'));
    }

    /**
     * Show the seller edit form with their products.
     */
    public function edit(int $id)
    {
        $seller = $this->sellerRepository->findOrFail($id);

        $products = $this->productRepository
            ->findWhere(['seller_id' => $seller->id])
            ->sortByDesc('id');

        $flatByProduct = $this->productFlatRepository
            ->findWhereIn('product_id', $products->pluck('id')->all())
            ->where('channel', core()->getDefaultChannelCode())
            ->where('locale', core()->getDefaultLocaleCodeFromDefaultChannel())
            ->keyBy('product_id');

        return view('marketplace::admin.sellers.edit', [
            'seller' => $seller,
            'products' => $products,
            'flatByProduct' => $flatByProduct,
        ]);
    }

    /**
     * Update a seller.
     */
    public function update(Request $request, int $id)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255',
            'slug' => [
                'required',
                'alpha_dash',
                'max:100',
                Rule::notIn(Seller::RESERVED_SLUGS),
                Rule::unique('sellers', 'slug')->ignore($id),
            ],
            'email' => 'required|email|unique:sellers,email,'.$id,
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:8|confirmed',
            'description' => 'nullable|string|max:1000',
            'status' => ['required', Rule::in(Seller::STATUSES)],
            'commission_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        $data = [
            'shop_name' => $request->input('shop_name'),
            'slug' => $request->input('slug'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'description' => $request->input('description'),
            'status' => $request->input('status'),
            'commission_rate' => $request->input('commission_rate') ?: null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->input('password'));
        }

        $this->sellerRepository->update($data, $id);

        return redirect()->route('admin.marketplace.sellers.index')
            ->with('success', trans('marketplace::sellers.flash.seller_updated'));
    }

    /**
     * Approve a seller.
     */
    public function approve(int $id)
    {
        $this->sellerRepository->update(['status' => Seller::STATUS_APPROVED], $id);

        return redirect()->back()->with('success', trans('marketplace::sellers.flash.seller_approved'));
    }

    /**
     * Reject a seller.
     */
    public function reject(int $id)
    {
        $this->sellerRepository->update(['status' => Seller::STATUS_REJECTED], $id);

        return redirect()->back()->with('success', trans('marketplace::sellers.flash.seller_rejected'));
    }

    /**
     * Suspend a seller.
     */
    public function suspend(int $id)
    {
        $this->sellerRepository->update(['status' => Seller::STATUS_SUSPENDED], $id);

        return redirect()->back()->with('success', trans('marketplace::sellers.flash.seller_suspended'));
    }

    /**
     * Mark a seller as verified so the badge shows on their shop.
     */
    public function verify(int $id)
    {
        $this->sellerRepository->update(['is_verified' => true], $id);

        return redirect()->back()->with('success', trans('marketplace::sellers.flash.seller_verified'));
    }

    /**
     * Remove a seller's verified badge.
     */
    public function unverify(int $id)
    {
        $this->sellerRepository->update(['is_verified' => false], $id);

        return redirect()->back()->with('success', trans('marketplace::sellers.flash.seller_verification_removed'));
    }

    /**
     * Approve one of the seller's products so it shows on the storefront.
     */
    public function approveProduct(int $sellerId, int $productId)
    {
        $productModel = $this->productRepository->findOrFail($productId);

        if ((int) $productModel->seller_id !== $sellerId) {
            abort(404);
        }

        Marketplace::setProductStatus($productModel, 1);

        SellerNotifications::notifyProduct($productModel, 'approved');

        return redirect()->back()->with('success', trans('marketplace::sellers.flash.product_approved_and_published'));
    }

    /**
     * Unapprove one of the seller's products so it hides from the storefront.
     */
    public function unapproveProduct(int $sellerId, int $productId)
    {
        $productModel = $this->productRepository->findOrFail($productId);

        if ((int) $productModel->seller_id !== $sellerId) {
            abort(404);
        }

        Marketplace::setProductStatus($productModel, 0);

        SellerNotifications::notifyProduct($productModel, 'rejected');

        return redirect()->back()->with('success', trans('marketplace::sellers.flash.product_hidden_from_the'));
    }
}
