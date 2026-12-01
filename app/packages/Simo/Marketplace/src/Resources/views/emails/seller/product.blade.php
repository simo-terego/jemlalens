<p>{{ trans('marketplace::notifications.new_order.greeting', ['shop_name' => $seller->shop_name]) }}</p>

<p>{{ trans('marketplace::notifications.product.body_'.$status, ['name' => $product->name]) }}</p>

<p>{{ trans('marketplace::notifications.product.view_product') }}</p>

<p><small>{{ trans('marketplace::notifications.footer', ['shop' => config('app.name')]) }}</small></p>
