<?php

namespace Simo\Marketplace\Http\Controllers\Seller;

use Illuminate\Http\Request;
use Simo\Marketplace\Repositories\SellerRepository;
use Webkul\Shop\Http\Controllers\Controller;

/**
 * Seller store branding: banner, logo and social links shown on the
 * public shop page.
 */
class SettingsController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected SellerRepository $sellerRepository
    ) {}

    /**
     * Show the branding settings form.
     */
    public function edit()
    {
        return view('marketplace::seller.settings.edit', [
            'seller' => auth('seller')->user(),
        ]);
    }

    /**
     * Update the seller's branding.
     */
    public function update(Request $request)
    {
        $seller = auth('seller')->user();

        $request->validate([
            'description' => 'nullable|string|max:1000',
            'banner' => 'nullable|image|max:2048',
            'logo' => 'nullable|image|max:1024',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'whatsapp' => 'nullable|string|max:30',
        ]);

        $data = $request->only(['description', 'facebook_url', 'instagram_url', 'whatsapp']);

        if ($request->hasFile('banner')) {
            $data['banner_path'] = $request->file('banner')->store('marketplace/sellers/banners', 'public');
        }

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('marketplace/sellers/logos', 'public');
        }

        $this->sellerRepository->update($data, $seller->id);

        return redirect()->route('shop.marketplace.seller.settings.edit')
            ->with('success', trans('marketplace::seller.settings_flash.store_branding_updated'));
    }
}
