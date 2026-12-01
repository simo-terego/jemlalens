<?php

namespace Simo\Marketplace\Support\Operations;

use Simo\Marketplace\Models\PosHeldCart;
use Simo\Marketplace\Models\PosRegister;
use Simo\Marketplace\Models\PosSale;
use Simo\Marketplace\Repositories\PosHeldCartRepository;
use Simo\Marketplace\Repositories\PosRegisterRepository;
use Simo\Marketplace\Repositories\PosSaleRepository;
use Webkul\Checkout\Contracts\Cart as CartContract;
use Webkul\Checkout\Facades\Cart;
use Webkul\Customer\Repositories\CustomerRepository;
use Webkul\Product\Repositories\ProductRepository;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Sales\Transformers\OrderResource;

class PosCheckout
{
    /**
     * Maximum discount a cashier may apply without admin approval (%).
     */
    public static function maxCashierDiscountPercent(): float
    {
        return (float) (core()->getConfigData('sales.marketplace.operations.pos_max_cashier_discount_percent') ?? 10);
    }

    /**
     * Whether big discounts need admin approval.
     */
    public static function discountApprovalRequired(): bool
    {
        $value = core()->getConfigData('sales.marketplace.operations.pos_discount_approval_required');

        return $value === null ? true : (bool) $value;
    }

    /**
     * Open a register (cash drawer / shift) for a cashier.
     */
    public static function openRegister(string $name, float $openingCash, int $cashierId): PosRegister
    {
        $open = app(PosRegisterRepository::class)->findOneWhere([
            'opened_by' => $cashierId,
            'status' => PosRegister::STATUS_OPEN,
        ]);

        if ($open) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.this_cashier_already_has', ['name' => $open->name]));
        }

        return app(PosRegisterRepository::class)->create([
            'name' => $name,
            'opened_by' => $cashierId,
            'opened_at' => now(),
            'opening_cash' => $openingCash,
            'status' => PosRegister::STATUS_OPEN,
        ]);
    }

    /**
     * Close a register with counted cash.
     *
     * Ownership is verified on every register action: only the cashier
     * who opened the register may close it.
     */
    public static function closeRegister(PosRegister $register, float $countedCash, int $cashierId): PosRegister
    {
        if ($register->status !== PosRegister::STATUS_OPEN) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.this_register_is_already'));
        }

        if ((int) $register->opened_by !== (int) $cashierId) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.only_the_cashier_who_2'));
        }

        $expected = static::expectedCash($register);

        app(PosRegisterRepository::class)->update([
            'closed_at' => now(),
            'closing_cash' => $countedCash,
            'expected_cash' => $expected,
            'difference' => round($countedCash - $expected, 2),
            'status' => PosRegister::STATUS_CLOSED,
        ], $register->id);

        return app(PosRegisterRepository::class)->find($register->id);
    }

    /**
     * Cash a register should hold: opening cash plus net cash sales.
     */
    public static function expectedCash(PosRegister $register): float
    {
        $sales = app(PosSaleRepository::class)->findWhere([
            'register_id' => $register->id,
            'status' => PosSale::STATUS_COMPLETED,
        ]);

        $net = (float) $sales->sum('paid') - (float) $sales->sum('change');

        return round($register->opening_cash + $net, 2);
    }

    /**
     * Largest discount the cashier may apply to this cart without approval.
     */
    public static function maxDiscountForCart(CartContract $cart): float
    {
        return round((float) $cart->sub_total * static::maxCashierDiscountPercent() / 100, 2);
    }

    /**
     * Build a snapshot of the working cart for hold / approval flows.
     */
    public static function snapshotCart(CartContract $cart, float $discount, float $paid, ?array $customerData = null): array
    {
        $items = [];

        foreach ($cart->items as $item) {
            $items[] = [
                'product_id' => $item->product_id,
                'quantity' => (int) $item->quantity,
            ];
        }

        return [
            'items' => $items,
            'discount' => $discount,
            'paid' => $paid,
            'customer_id' => $cart->customer_id,
            'customer' => $customerData,
        ];
    }

    /**
     * Complete a POS sale from the working cart.
     *
     * Creates a normal Bagisto order (cash, completed) so the sale flows
     * through the same orders, commissions and reports as online sales;
     * stock is decremented by the order creation itself. A POS sale is
     * not a COD case, so any case auto-created for the order is removed.
     */
    public static function checkoutFromCart(CartContract $cart, PosRegister $register, float $discount, float $paid, int $cashierId): array
    {
        if ($register->status !== PosRegister::STATUS_OPEN) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.the_register_is_closed'));
        }

        if ((int) $register->opened_by !== (int) $cashierId) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.only_the_cashier_who'));
        }

        if ($cart->items->isEmpty()) {
            throw new \InvalidArgumentException(trans('marketplace::operations.pos_flash.the_cart_is_empty'));
        }

        Cart::setCart($cart);

        if (Cart::hasError()) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.the_cart_has_errors', ['list' => implode(', ', (array) Cart::getErrors())]));
        }

        Cart::collectTotals();

        $cart = Cart::getCart();

        $discount = min(max(0, $discount), (float) $cart->sub_total);

        $data = (new OrderResource($cart))->jsonSerialize();

        $data['discount_amount'] = $discount;
        $data['base_discount_amount'] = $discount;
        $data['grand_total'] = round((float) $data['grand_total'] - $discount, 2);
        $data['base_grand_total'] = round((float) $data['base_grand_total'] - $discount, 2);

        $total = (float) $data['grand_total'];

        if ($paid < $total) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.paid_amount_is_less'));
        }

        $order = app(OrderRepository::class)->create($data);

        app(OrderRepository::class)->updateOrderStatus($order, Order::STATUS_COMPLETED);

        CodPipeline::removeCaseForOrder($order->id);

        $sale = app(PosSaleRepository::class)->create([
            'register_id' => $register->id,
            'order_id' => $order->id,
            'cashier_id' => $cashierId,
            'payment_method' => 'cash',
            'total' => $total,
            'paid' => $paid,
            'change' => round($paid - $total, 2),
            'discount_amount' => $discount,
            'status' => PosSale::STATUS_COMPLETED,
        ]);

        Cart::removeCart($cart);

        return [$order, $sale];
    }

    /**
     * Rebuild a working cart from a held-cart snapshot.
     */
    public static function rebuildCartFromSnapshot(array $snapshot): CartContract
    {
        $customer = null;

        if (! empty($snapshot['customer_id'])) {
            $customer = app(CustomerRepository::class)->find($snapshot['customer_id']);
        }

        $cart = Cart::createCart($customer ? ['customer' => $customer] : []);

        foreach ($snapshot['items'] as $item) {
            $product = app(ProductRepository::class)->find($item['product_id']);

            if (! $product) {
                throw new \InvalidArgumentException(trans('marketplace::operations.errors.product_product_id_no', ['product_id' => $item['product_id']]));
            }

            $result = Cart::addProduct($product, [
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
            ]);

            if ($result instanceof \Exception) {
                throw $result;
            }
        }

        static::prepareCartAddresses($cart, $snapshot['customer'] ?? null);

        Cart::saveShippingMethod('free_free');
        Cart::savePaymentMethod(['method' => 'cashondelivery']);

        return Cart::getCart();
    }

    /**
     * Complete a POS sale from a held-cart snapshot (resume / approval).
     */
    public static function checkoutFromSnapshot(PosHeldCart $held, PosRegister $register, int $cashierId): array
    {
        $snapshot = $held->snapshot;

        $cart = static::rebuildCartFromSnapshot($snapshot);

        [$order, $sale] = static::checkoutFromCart(
            $cart,
            $register,
            (float) ($snapshot['discount'] ?? 0),
            (float) ($snapshot['paid'] ?? 0),
            $cashierId
        );

        app(PosHeldCartRepository::class)->update(['status' => PosHeldCart::STATUS_CONVERTED], $held->id);

        return [$order, $sale];
    }

    /**
     * Fill billing + shipping addresses on a POS cart.
     */
    public static function prepareCartAddresses(CartContract $cart, ?array $customerData = null): void
    {
        $address = [
            'first_name' => $customerData['first_name'] ?? 'Walk-in',
            'last_name' => $customerData['last_name'] ?? 'Customer',
            'email' => $customerData['email'] ?? 'pos-walkin@marketplace.local',
            'phone' => $customerData['phone'] ?? '',
            'city' => $customerData['city'] ?? 'Casablanca',
            'address' => [$customerData['address'] ?? 'In-store sale'],
            'country' => 'MA',
            'state' => $customerData['city'] ?? 'Casablanca',
            'postcode' => $customerData['postcode'] ?? '20000',
        ];

        Cart::setCart($cart);

        Cart::saveAddresses([
            'billing' => $address,
            'shipping' => $address,
        ]);
    }
}
