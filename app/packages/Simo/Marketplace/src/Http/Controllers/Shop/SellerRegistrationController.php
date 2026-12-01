<?php

namespace Simo\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Simo\Marketplace\Models\Seller;
use Simo\Marketplace\Repositories\SellerRepository;
use Simo\Marketplace\Support\Marketplace;
use Webkul\CMS\Models\PageTranslationProxy;
use Webkul\CMS\Repositories\PageRepository;
use Webkul\Shop\Http\Controllers\Controller;

class SellerRegistrationController extends Controller
{
    /**
     * English url_keys of the seller onboarding CMS pages, in display order.
     */
    protected const ONBOARDING_PAGE_KEYS = [
        'how-to-sell',
        'commission-10-percent',
        'seller-rules',
    ];

    /**
     * Create the controller.
     */
    public function __construct(
        protected SellerRepository $sellerRepository,
        protected PageRepository $pageRepository
    ) {
        $this->middleware('throttle:5,1')->only('store');
    }

    /**
     * Show the seller registration form.
     */
    public function show()
    {
        return view('marketplace::shop.become-seller', [
            'registrationOpen' => Marketplace::registrationOpen(),
            'onboardingPages' => $this->onboardingPages(),
        ]);
    }

    /**
     * Register a new seller as pending approval.
     */
    public function store(Request $request)
    {
        if ($request->filled('website')) {
            return redirect()->back()->with('error', trans('marketplace::shop.registration_flash.your_application_could_not'));
        }

        if (! Marketplace::registrationOpen()) {
            return redirect()->back()->with('error', trans('marketplace::shop.become_seller.seller_registration_is_currently'));
        }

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
        ]);

        $this->sellerRepository->create([
            'shop_name' => $request->input('shop_name'),
            'slug' => $request->input('slug'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->input('password')),
            'description' => $request->input('description'),
            'status' => Seller::STATUS_PENDING,
        ]);

        return redirect()->route('shop.marketplace.seller.login')
            ->with('success', trans('marketplace::shop.registration_flash.your_seller_application_has'));
    }

    /**
     * Onboarding CMS pages in the current locale, for the registration page.
     */
    protected function onboardingPages(): array
    {
        $pages = [];

        foreach (self::ONBOARDING_PAGE_KEYS as $urlKey) {
            $translation = PageTranslationProxy::modelClass()::where('url_key', $urlKey)->first();

            if (! $translation) {
                continue;
            }

            $page = $this->pageRepository->find($translation->cms_page_id);

            if (! $page) {
                continue;
            }

            $localized = $page->translate(app()->getLocale()) ?? $translation;

            $pages[] = [
                'title' => $localized->page_title,
                'url' => route('shop.cms.page', $localized->url_key),
            ];
        }

        return $pages;
    }
}
