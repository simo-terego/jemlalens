<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::seller.orders_index.my_orders') }}
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::seller.products_index.my_orders') }}</h1>

        <div class="mt-6 flex gap-2 text-sm">
            <a href="{{ route('shop.marketplace.seller.dashboard') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.dashboard') }}</a>
            <a href="{{ route('shop.marketplace.seller.products.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.my_products_2') }}</a>
            <a href="{{ route('shop.marketplace.seller.orders.index') }}" class="rounded-md bg-blue-500 px-4 py-2 font-medium text-white">{{ trans('marketplace::seller.products_index.my_orders') }}</a>
            <a href="{{ route('shop.marketplace.seller.payouts.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.payouts') }}</a>
            <a href="{{ route('shop.marketplace.seller.import.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.import_products') }}</a>
        </div>

        @if ($orders->isEmpty())
            <p class="mt-6 text-sm text-zinc-600">{{ trans('marketplace::seller.dashboard_index.no_orders_yet') }}</p>
        @else
            <div class="mt-6 overflow-x-auto rounded-lg border border-zinc-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.order') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.date') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.products_index.status') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.orders_index.your_items') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.orders_index.your_total') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.commission') }}</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white">
                        @foreach ($orders as $order)
                            @php $orderItems = $itemsByOrder->get($order->id, collect()); @endphp
                            <tr>
                                <td class="px-4 py-3 font-medium">#{{ $order->increment_id }} @if (($pendingRequestsByOrder[$order->id] ?? 0) > 0)
                                        <span class="ml-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">{{ trans('marketplace::seller.orders_index.id_request_s_pending', ['id' => $pendingRequestsByOrder[$order->id]]) }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-zinc-600">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $order->status }}</td>
                                <td class="px-4 py-3">{{ $orderItems->sum('qty_ordered') }}</td>
                                <td class="px-4 py-3">{{ core()->formatBasePrice($orderItems->sum('base_total')) }}</td>
                                <td class="px-4 py-3">{{ core()->formatBasePrice($orderItems->sum('commission_amount')) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('shop.marketplace.seller.orders.show', $order->id) }}" class="font-medium text-blue-600 hover:underline">{{ trans('marketplace::seller.orders_index.view') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-shop::layouts>
