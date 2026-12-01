<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::seller.orders_view.order_increment_id', ['increment_id' => $order->increment_id]) }}
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <a href="{{ route('shop.marketplace.seller.orders.index') }}" class="text-sm font-medium text-blue-600 hover:underline">{{ trans('marketplace::seller.orders_view.back_to_my_orders') }}</a>

        <h1 class="mt-4 text-2xl font-bold text-zinc-800">{{ trans('marketplace::seller.orders_view.order_increment_id', ['increment_id' => $order->increment_id]) }}</h1>

        <p class="mt-1 text-sm text-zinc-500">
            {{ trans('marketplace::seller.orders_view.placed_created_at_status', ['created_at' => $order->created_at->format('d M Y H:i'), 'status' => $order->status, 'payment' => $order->payment->method ?? '-']) }}
        </p>

        <h2 class="mt-8 text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.orders_view.your_items_in_this') }}</h2>

        <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::seller.products_index.product') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.qty') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::seller.products_index.price') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.total') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::seller.orders_view.commission_rate') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.commission') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::seller.orders_view.your_payout') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 bg-white">
                    @foreach ($items as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium text-zinc-800">{{ $item->name }}</td>
                            <td class="px-4 py-3">{{ $item->qty_ordered }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($item->base_price) }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($item->base_total) }}</td>
                            <td class="px-4 py-3">{{ $item->commission_rate }}%</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($item->commission_amount) }}</td>
                            <td class="px-4 py-3 font-semibold">{{ core()->formatBasePrice($item->base_total - $item->commission_amount) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-end">
            <div class="grid gap-1 text-sm">
                <div class="flex justify-between gap-8">
                    <span class="text-zinc-600">{{ trans('marketplace::seller.orders_view.your_items_total') }}</span>
                    <span class="font-semibold">{{ core()->formatBasePrice($items->sum('base_total')) }}</span>
                </div>
                <div class="flex justify-between gap-8">
                    <span class="text-zinc-600">{{ trans('marketplace::seller.dashboard_index.commission') }}</span>
                    <span class="font-semibold">{{ core()->formatBasePrice($items->sum('commission_amount')) }}</span>
                </div>
                <div class="flex justify-between gap-8 border-t border-zinc-200 pt-1">
                    <span class="text-zinc-600">{{ trans('marketplace::seller.orders_view.your_payout') }}</span>
                    <span class="font-bold">{{ core()->formatBasePrice($items->sum('base_total') - $items->sum('commission_amount')) }}</span>
                </div>
            </div>
        </div>

        <h2 class="mt-8 text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.orders_view.cancel_return_requests') }}</h2>

        @if ($returnRequests->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.orders_view.no_cancel_or_return') }}</p>
        @else
            <div class="mt-3 space-y-3">
                @foreach ($returnRequests as $request)
                    <div class="rounded-lg border border-zinc-200 bg-white p-4 text-sm">
                        <p class="font-semibold text-zinc-800">{{ $request->type === 'cancel' ? 'Cancellation' : 'Return' }} — {{ ucfirst($request->status) }}</p>
                        <p class="mt-1 text-zinc-700">{{ $request->reason }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $request->customer?->first_name }} {{ $request->customer?->last_name }} · {{ $request->created_at->format('d M Y H:i') }}</p>
                        @if ($request->admin_note)
                            <p class="mt-2 rounded-md bg-zinc-50 px-3 py-2 text-zinc-700">{{ trans('marketplace::seller.orders_view.store_reply_admin_note', ['admin_note' => $request->admin_note]) }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $returnRequests->links() }}</div>
        @endif

        @if ($order->shipping_address)
            <h2 class="mt-8 text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.orders_view.shipping_address') }}</h2>
            <p class="mt-2 text-sm text-zinc-600">
                {{ $order->shipping_address->first_name }} {{ $order->shipping_address->last_name }}<br>
                {{ $order->shipping_address->address1 }}<br>
                {{ $order->shipping_address->city }}, {{ $order->shipping_address->country }}<br>
                {{ $order->shipping_address->phone }}
            </p>
        @endif
    </div>
</x-shop::layouts>
