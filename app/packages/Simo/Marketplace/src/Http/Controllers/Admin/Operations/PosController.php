<?php

namespace Simo\Marketplace\Http\Controllers\Admin\Operations;

use Illuminate\Http\Request;
use Simo\Marketplace\Models\PosHeldCart;
use Simo\Marketplace\Models\PosRegister;
use Simo\Marketplace\Repositories\PosHeldCartRepository;
use Simo\Marketplace\Repositories\PosRegisterRepository;
use Simo\Marketplace\Repositories\PosSaleRepository;
use Simo\Marketplace\Support\Operations\PosCheckout;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Checkout\Facades\Cart;
use Webkul\Customer\Repositories\CustomerRepository;
use Webkul\Product\Repositories\ProductFlatRepository;
use Webkul\Product\Repositories\ProductRepository;

class PosController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected PosRegisterRepository $posRegisterRepository,
        protected PosSaleRepository $posSaleRepository,
        protected PosHeldCartRepository $posHeldCartRepository,
        protected CustomerRepository $customerRepository,
        protected ProductRepository $productRepository,
        protected ProductFlatRepository $productFlatRepository
    ) {}

    /**
     * The cashier id for every register action.
     */
    protected function cashierId(): int
    {
        return (int) auth('admin')->id();
    }

    /**
     * The cashier's active register, if any.
     */
    protected function activeRegister(): ?PosRegister
    {
        $registerId = session('pos_register_id');

        if (! $registerId) {
            return null;
        }

        $register = $this->posRegisterRepository->find($registerId);

        if (! $register || $register->status !== PosRegister::STATUS_OPEN) {
            return null;
        }

        if ((int) $register->opened_by !== $this->cashierId()) {
            return null;
        }

        return $register;
    }

    /**
     * Registers list: open registers and recent history.
     */
    public function registers()
    {
        $registers = $this->posRegisterRepository->orderBy('id', 'desc')->limit(20);

        return view('marketplace::admin.operations.pos.registers', [
            'registers' => $registers,
            'activeRegister' => $this->activeRegister(),
        ]);
    }

    /**
     * Open a register.
     */
    public function openRegister(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'opening_cash' => 'required|numeric|min:0',
        ]);

        try {
            $register = PosCheckout::openRegister($data['name'], (float) $data['opening_cash'], $this->cashierId());
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('admin.marketplace.operations.pos.registers')
                ->with('error', $e->getMessage());
        }

        session(['pos_register_id' => $register->id]);

        return redirect()->route('admin.marketplace.operations.pos.sale')
            ->with('success', trans('marketplace::operations.pos_flash.register_name_opened', ['name' => $register->name]));
    }

    /**
     * Select an open register as the active one.
     */
    public function selectRegister(int $id)
    {
        $register = $this->posRegisterRepository->findOrFail($id);

        if ($register->status !== PosRegister::STATUS_OPEN || (int) $register->opened_by !== $this->cashierId()) {
            return redirect()->route('admin.marketplace.operations.pos.registers')
                ->with('error', trans('marketplace::operations.pos_flash.only_the_cashier_who_2'));
        }

        session(['pos_register_id' => $register->id]);

        return redirect()->route('admin.marketplace.operations.pos.sale');
    }

    /**
     * Close a register with counted cash.
     */
    public function closeRegister(Request $request, int $id)
    {
        $data = $request->validate([
            'closing_cash' => 'required|numeric|min:0',
        ]);

        $register = $this->posRegisterRepository->findOrFail($id);

        try {
            $register = PosCheckout::closeRegister($register, (float) $data['closing_cash'], $this->cashierId());
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('admin.marketplace.operations.pos.registers')
                ->with('error', $e->getMessage());
        }

        if ((int) session('pos_register_id') === (int) $id) {
            session()->forget('pos_register_id');
        }

        return redirect()->route('admin.marketplace.operations.pos.registers')
            ->with('success', trans('marketplace::operations.pos_flash.register_closed_difference_amount', ['amount' => core()->formatBasePrice($register->difference)]));
    }

    /**
     * POS sale screen with the working cart.
     */
    public function sale(Request $request)
    {
        $register = $this->activeRegister();

        if (! $register) {
            return redirect()->route('admin.marketplace.operations.pos.registers')
                ->with('error', trans('marketplace::operations.pos_flash.open_a_register_first'));
        }

        $cart = Cart::getCart();

        if (! $cart) {
            $customer = null;

            $sessionCustomer = session('pos_customer');

            if (! empty($sessionCustomer['customer_id'])) {
                $customer = $this->customerRepository->find($sessionCustomer['customer_id']);
            }

            $cart = Cart::createCart($customer ? ['customer' => $customer] : []);
        }

        Cart::setCart($cart);

        if ($cart->items->isNotEmpty()) {
            Cart::collectTotals();

            $cart = Cart::getCart();
        }

        $searchResults = [];
        $query = trim((string) $request->get('q', ''));

        if ($query !== '') {
            $channel = core()->getDefaultChannelCode();
            $locale = core()->getDefaultLocaleCodeFromDefaultChannel();

            $byName = $this->productFlatRepository->findWhere([
                ['channel', '=', $channel],
                ['locale', '=', $locale],
                ['status', '=', 1],
                ['name', 'like', '%'.$query.'%'],
            ]);

            $bySku = $this->productFlatRepository->findWhere([
                ['channel', '=', $channel],
                ['locale', '=', $locale],
                ['status', '=', 1],
                ['sku', 'like', '%'.$query.'%'],
            ]);

            $searchResults = $byName->merge($bySku)->unique('product_id')->take(20)->map(fn ($flat) => [
                'id' => $flat->product_id,
                'name' => $flat->name,
                'sku' => $flat->sku,
                'price' => (float) $flat->price,
                'price_formatted' => core()->formatBasePrice($flat->price),
            ])->values()->all();
        }

        $held = $this->posHeldCartRepository->findWhere([
            'cashier_id' => $this->cashierId(),
            'status' => PosHeldCart::STATUS_HELD,
        ]);

        $pendingApprovals = $this->posHeldCartRepository->findWhere([
            'status' => PosHeldCart::STATUS_PENDING_APPROVAL,
        ]);

        return view('marketplace::admin.operations.pos.sale', [
            'register' => $register,
            'cart' => $cart,
            'discount' => (float) session('pos_discount', 0),
            'maxDiscount' => PosCheckout::maxDiscountForCart($cart),
            'customerData' => session('pos_customer'),
            'held' => $held,
            'pendingApprovals' => $pendingApprovals,
            'searchResults' => $searchResults,
            'query' => $query,
        ]);
    }

    /**
     * Search active products by name or SKU (AJAX).
     */
    public function searchProducts(Request $request)
    {
        $query = trim((string) $request->get('q', ''));

        if ($query === '') {
            return response()->json([]);
        }

        $channel = core()->getDefaultChannelCode();
        $locale = core()->getDefaultLocaleCodeFromDefaultChannel();

        $byName = $this->productFlatRepository->findWhere([
            ['channel', '=', $channel],
            ['locale', '=', $locale],
            ['status', '=', 1],
            ['name', 'like', '%'.$query.'%'],
        ]);

        $bySku = $this->productFlatRepository->findWhere([
            ['channel', '=', $channel],
            ['locale', '=', $locale],
            ['status', '=', 1],
            ['sku', 'like', '%'.$query.'%'],
        ]);

        $results = $byName->merge($bySku)->unique('product_id')->take(20)->map(fn ($flat) => [
            'id' => $flat->product_id,
            'name' => $flat->name,
            'sku' => $flat->sku,
            'price' => (float) $flat->price,
            'price_formatted' => core()->formatBasePrice($flat->price),
        ])->values();

        return response()->json($results);
    }

    /**
     * Add a product to the working cart.
     */
    public function addItem(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = $this->productRepository->findOrFail($data['product_id']);

        $result = Cart::addProduct($product, [
            'product_id' => $product->id,
            'quantity' => $data['quantity'] ?? 1,
        ]);

        if ($result instanceof \Exception) {
            return redirect()->route('admin.marketplace.operations.pos.sale')
                ->with('error', $result->getMessage());
        }

        return redirect()->route('admin.marketplace.operations.pos.sale');
    }

    /**
     * Update a cart item quantity.
     */
    public function updateItem(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|integer',
            'quantity' => 'required|integer|min:0',
        ]);

        try {
            Cart::updateItems(['qty' => [$data['item_id'] => $data['quantity']]]);
        } catch (\Exception $e) {
            return redirect()->route('admin.marketplace.operations.pos.sale')
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.marketplace.operations.pos.sale');
    }

    /**
     * Remove a cart item.
     */
    public function removeItem(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|integer',
        ]);

        Cart::removeItem($data['item_id']);

        return redirect()->route('admin.marketplace.operations.pos.sale');
    }

    /**
     * Set the discount for the working cart.
     */
    public function setDiscount(Request $request)
    {
        $data = $request->validate([
            'discount' => 'required|numeric|min:0',
        ]);

        session(['pos_discount' => (float) $data['discount']]);

        return redirect()->route('admin.marketplace.operations.pos.sale');
    }

    /**
     * Attach a registered customer (or walk-in) to the sale.
     */
    public function setCustomer(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'nullable|integer',
            'email' => 'nullable|email|max:255',
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:255',
        ]);

        $customer = null;

        if (! empty($data['customer_id'])) {
            $customer = $this->customerRepository->findOrFail($data['customer_id']);
        } elseif (! empty($data['email'])) {
            $customer = $this->customerRepository->findOneByField('email', $data['email']);
        }

        $customerData = $customer ? [
            'customer_id' => $customer->id,
            'first_name' => $customer->first_name,
            'last_name' => $customer->last_name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'city' => $data['city'] ?? 'Casablanca',
            'address' => 'In-store sale',
            'postcode' => '20000',
        ] : [
            'customer_id' => null,
            'first_name' => $data['first_name'] ?? 'Walk-in',
            'last_name' => $data['last_name'] ?? 'Customer',
            'email' => 'pos-walkin@marketplace.local',
            'phone' => $data['phone'] ?? '',
            'city' => $data['city'] ?? 'Casablanca',
            'address' => 'In-store sale',
            'postcode' => '20000',
        ];

        $cart = Cart::getCart();

        if ($cart && $cart->items->isNotEmpty()) {
            $items = $cart->items->map(fn ($item) => [
                'product_id' => $item->product_id,
                'quantity' => (int) $item->quantity,
            ])->all();

            Cart::removeCart($cart);

            $cart = Cart::createCart($customer ? ['customer' => $customer] : []);

            foreach ($items as $item) {
                $product = $this->productRepository->find($item['product_id']);

                if (! $product) {
                    continue;
                }

                Cart::addProduct($product, [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                ]);
            }
        } elseif ($cart) {
            Cart::removeCart($cart);

            Cart::createCart($customer ? ['customer' => $customer] : []);
        }

        session(['pos_customer' => $customerData]);

        return redirect()->route('admin.marketplace.operations.pos.sale');
    }

    /**
     * Complete the sale: cash payment, order creation, receipt.
     */
    public function checkout(Request $request)
    {
        $register = $this->activeRegister();

        if (! $register) {
            return redirect()->route('admin.marketplace.operations.pos.registers')
                ->with('error', trans('marketplace::operations.pos_flash.open_a_register_first'));
        }

        $data = $request->validate([
            'paid' => 'required|numeric|min:0',
        ]);

        $cart = Cart::getCart();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('admin.marketplace.operations.pos.sale')
                ->with('error', trans('marketplace::operations.pos_flash.the_cart_is_empty'));
        }

        Cart::collectTotals();

        $cart = Cart::getCart();

        $discount = min((float) session('pos_discount', 0), (float) $cart->sub_total);
        $total = round((float) $cart->grand_total - $discount, 2);
        $paid = (float) $data['paid'];

        if ($paid < $total) {
            return redirect()->route('admin.marketplace.operations.pos.sale')
                ->with('error', trans('marketplace::operations.pos_flash.paid_amount_is_less', ['amount' => core()->formatBasePrice($total)]));
        }

        if (
            PosCheckout::discountApprovalRequired()
            && $discount > PosCheckout::maxDiscountForCart($cart)
        ) {
            $snapshot = PosCheckout::snapshotCart($cart, $discount, $paid, session('pos_customer'));

            $this->posHeldCartRepository->create([
                'register_id' => $register->id,
                'cashier_id' => $this->cashierId(),
                'snapshot' => $snapshot,
                'status' => PosHeldCart::STATUS_PENDING_APPROVAL,
                'note' => 'Discount '.core()->formatBasePrice($discount).' exceeds the cashier limit of '.core()->formatBasePrice(PosCheckout::maxDiscountForCart($cart)).'.',
            ]);

            Cart::removeCart($cart);
            session()->forget(['pos_discount', 'pos_customer']);

            return redirect()->route('admin.marketplace.operations.pos.held')
                ->with('success', trans('marketplace::operations.pos_flash.discount_exceeds_the_cashier'));
        }

        try {
            PosCheckout::prepareCartAddresses($cart, session('pos_customer'));

            Cart::saveShippingMethod('free_free');
            Cart::savePaymentMethod(['method' => 'cashondelivery']);

            [$order, $sale] = PosCheckout::checkoutFromCart(Cart::getCart(), $register, $discount, $paid, $this->cashierId());
        } catch (\Throwable $e) {
            return redirect()->route('admin.marketplace.operations.pos.sale')
                ->with('error', $e->getMessage());
        }

        session()->forget(['pos_discount', 'pos_customer']);

        return redirect()->route('admin.marketplace.operations.pos.receipt', $sale->id)
            ->with('success', trans('marketplace::operations.pos_flash.sale_completed_order_increment', ['increment_id' => $order->increment_id, 'amount' => core()->formatBasePrice($sale->change)]));
    }

    /**
     * Park the working cart (hold).
     */
    public function hold(Request $request)
    {
        $register = $this->activeRegister();

        if (! $register) {
            return redirect()->route('admin.marketplace.operations.pos.registers')
                ->with('error', trans('marketplace::operations.pos_flash.open_a_register_first'));
        }

        $cart = Cart::getCart();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('admin.marketplace.operations.pos.sale')
                ->with('error', trans('marketplace::operations.pos_flash.the_cart_is_empty'));
        }

        $snapshot = PosCheckout::snapshotCart($cart, (float) session('pos_discount', 0), 0, session('pos_customer'));

        $this->posHeldCartRepository->create([
            'register_id' => $register->id,
            'cashier_id' => $this->cashierId(),
            'snapshot' => $snapshot,
            'status' => PosHeldCart::STATUS_HELD,
            'note' => $request->get('note'),
        ]);

        Cart::removeCart($cart);
        session()->forget(['pos_discount', 'pos_customer']);

        return redirect()->route('admin.marketplace.operations.pos.held')
            ->with('success', trans('marketplace::operations.pos_flash.cart_held'));
    }

    /**
     * Held carts and sales waiting for discount approval.
     */
    public function held()
    {
        $held = $this->posHeldCartRepository->all()->sortByDesc('id');

        return view('marketplace::admin.operations.pos.held', [
            'held' => $held,
        ]);
    }

    /**
     * Resume a held cart on the sale screen.
     */
    public function resume(int $id)
    {
        $held = $this->posHeldCartRepository->findOrFail($id);

        if ($held->status !== PosHeldCart::STATUS_HELD) {
            return redirect()->route('admin.marketplace.operations.pos.held')
                ->with('error', trans('marketplace::operations.pos_flash.only_a_held_cart'));
        }

        if ((int) $held->cashier_id !== $this->cashierId()) {
            return redirect()->route('admin.marketplace.operations.pos.held')
                ->with('error', trans('marketplace::operations.pos_flash.only_the_cashier_who'));
        }

        try {
            $cart = PosCheckout::rebuildCartFromSnapshot($held->snapshot);
        } catch (\Throwable $e) {
            return redirect()->route('admin.marketplace.operations.pos.held')
                ->with('error', $e->getMessage());
        }

        session([
            'pos_register_id' => $held->register_id,
            'pos_discount' => (float) ($held->snapshot['discount'] ?? 0),
            'pos_customer' => $held->snapshot['customer'] ?? null,
        ]);

        $this->posHeldCartRepository->delete($held->id);

        return redirect()->route('admin.marketplace.operations.pos.sale');
    }

    /**
     * Approve a sale waiting for discount approval: creates the order.
     */
    public function approve(int $id)
    {
        $held = $this->posHeldCartRepository->findOrFail($id);

        if ($held->status !== PosHeldCart::STATUS_PENDING_APPROVAL) {
            return redirect()->route('admin.marketplace.operations.pos.held')
                ->with('error', trans('marketplace::operations.pos_flash.only_a_sale_waiting_2'));
        }

        $register = $this->posRegisterRepository->find($held->register_id);

        if (! $register || $register->status !== PosRegister::STATUS_OPEN) {
            return redirect()->route('admin.marketplace.operations.pos.held')
                ->with('error', trans('marketplace::operations.pos_flash.the_register_of_this'));
        }

        try {
            [$order, $sale] = PosCheckout::checkoutFromSnapshot($held, $register, (int) $held->cashier_id);
        } catch (\Throwable $e) {
            return redirect()->route('admin.marketplace.operations.pos.held')
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.marketplace.operations.pos.receipt', $sale->id)
            ->with('success', trans('marketplace::operations.pos_flash.sale_approved_and_completed', ['increment_id' => $order->increment_id]));
    }

    /**
     * Reject a sale waiting for discount approval.
     */
    public function reject(int $id)
    {
        $held = $this->posHeldCartRepository->findOrFail($id);

        if ($held->status !== PosHeldCart::STATUS_PENDING_APPROVAL) {
            return redirect()->route('admin.marketplace.operations.pos.held')
                ->with('error', trans('marketplace::operations.pos_flash.only_a_sale_waiting'));
        }

        $this->posHeldCartRepository->update(['status' => PosHeldCart::STATUS_REJECTED], $id);

        return redirect()->route('admin.marketplace.operations.pos.held')
            ->with('success', trans('marketplace::operations.pos_flash.sale_rejected'));
    }

    /**
     * POS sales history.
     */
    public function history()
    {
        $sales = $this->posSaleRepository->all()->sortByDesc('id');

        return view('marketplace::admin.operations.pos.history', [
            'sales' => $sales,
        ]);
    }

    /**
     * Thermal-friendly receipt for a sale.
     */
    public function receipt(int $id)
    {
        $sale = $this->posSaleRepository->findOrFail($id);

        return view('marketplace::admin.operations.pos.receipt', [
            'sale' => $sale,
            'order' => $sale->order,
            'register' => $sale->register,
        ]);
    }
}
