<?php

namespace Simo\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Simo\Marketplace\Models\Seller;
use Webkul\Shop\Http\Controllers\Controller;

class SellerSessionController extends Controller
{
    /**
     * Show the seller login form.
     */
    public function show()
    {
        if (auth('seller')->check()) {
            return redirect()->route('shop.marketplace.seller.dashboard');
        }

        return view('marketplace::shop.seller-login');
    }

    /**
     * Log the seller in.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $seller = Seller::where('email', $request->input('email'))->first();

        if (
            $seller
            && $seller->status === Seller::STATUS_PENDING
        ) {
            return redirect()->back()->with('error', trans('marketplace::shop.seller_login_flash.your_shop_is_still'));
        }

        if (
            $seller
            && in_array($seller->status, [Seller::STATUS_REJECTED, Seller::STATUS_SUSPENDED], true)
        ) {
            return redirect()->back()->with('error', trans('marketplace::shop.seller_login_flash.your_seller_account_is'));
        }

        if (! auth('seller')->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return redirect()->back()->with('error', trans('marketplace::shop.seller_login_flash.these_credentials_do_not'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('shop.marketplace.seller.dashboard'));
    }

    /**
     * Log the seller out.
     */
    public function logout(Request $request)
    {
        auth('seller')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('shop.home.index');
    }
}
