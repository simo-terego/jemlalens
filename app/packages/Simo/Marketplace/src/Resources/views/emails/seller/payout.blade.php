<p>{{ trans('marketplace::notifications.new_order.greeting', ['shop_name' => $seller->shop_name]) }}</p>

<p>{{ trans('marketplace::notifications.payout.amount', ['amount' => number_format((float) $payout->amount, 2)]) }}</p>

<p>{{ trans('marketplace::notifications.payout.body_'.$status, ['amount' => number_format((float) $payout->amount, 2)]) }}</p>

<p><small>{{ trans('marketplace::notifications.footer', ['shop' => config('app.name')]) }}</small></p>
