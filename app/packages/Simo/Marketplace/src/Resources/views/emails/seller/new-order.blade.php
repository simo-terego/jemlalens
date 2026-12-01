<p>{{ trans('marketplace::notifications.new_order.greeting', ['shop_name' => $seller->shop_name]) }}</p>

<p>{{ trans('marketplace::notifications.new_order.body') }}</p>

<p><strong>{{ trans('marketplace::notifications.new_order.order', ['order_id' => $order->increment_id]) }}</strong></p>

<p>{{ trans('marketplace::notifications.new_order.items') }}:</p>

<ul>
    @foreach ($items as $item)
        <li>{{ trans('marketplace::notifications.seller_new_order.name_times_value_value', ['name' => $item->name, 'qty' => (int) $item->qty_ordered, 'total' => core()->formatBasePrice($item->base_total)]) }}</li>
    @endforeach
</ul>

<p>{{ trans('marketplace::notifications.new_order.total', ['amount' => number_format((float) $items->sum('base_total'), 2)]) }}</p>

<p>{{ trans('marketplace::notifications.new_order.view_order') }}</p>

<p><small>{{ trans('marketplace::notifications.footer', ['shop' => config('app.name')]) }}</small></p>
