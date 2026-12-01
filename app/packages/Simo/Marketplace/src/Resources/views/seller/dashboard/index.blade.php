<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::seller.dashboard_index.seller_dashboard') }}
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-zinc-800">{{ $seller->shop_name }}</h1>
                <p class="mt-1 text-sm text-zinc-500">
                    {{ trans('marketplace::seller.dashboard_index.commission_rate_commissionrate_shop', ['commissionRate' => $commissionRate]) }}
                    <a href="{{ route('shop.marketplace.seller.shop', $seller->slug) }}" class="text-blue-600 hover:underline">{{ trans('marketplace::seller.dashboard_index.seller_slug', ['slug' => $seller->slug]) }}</a>
                </p>
            </div>

            <form method="POST" action="{{ route('shop.marketplace.seller.logout') }}">
                @csrf
                <button type="submit" class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                    {{ trans('marketplace::seller.dashboard_index.log_out') }}
                </button>
            </form>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        <div class="mt-6 flex gap-2 text-sm">
            <a href="{{ route('shop.marketplace.seller.dashboard') }}" class="rounded-md bg-blue-500 px-4 py-2 font-medium text-white">{{ trans('marketplace::seller.products_index.dashboard') }}</a>
            <a href="{{ route('shop.marketplace.seller.products.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.my_products_2') }}</a>
            <a href="{{ route('shop.marketplace.seller.orders.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.my_orders') }}</a>
            <a href="{{ route('shop.marketplace.seller.payouts.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.payouts') }}</a>
            <a href="{{ route('shop.marketplace.seller.coupons.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.coupons_index.coupons') }}</a>
            <a href="{{ route('shop.marketplace.seller.reviews.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.coupons_index.reviews') }}</a>
            <a href="{{ route('shop.marketplace.seller.settings.edit') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.coupons_index.store_settings') }}</a>
            <a href="{{ route('shop.marketplace.seller.import.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.import_products') }}</a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::seller.coupons_index.products') }}</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $productsCount }}</p>
                <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::seller.dashboard_index.approvedcount_approved_pendingcount_pend', ['approvedCount' => $approvedCount, 'pendingCount' => $pendingCount]) }}</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::seller.dashboard_index.orders') }}</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $ordersCount }}</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::seller.dashboard_index.total_sales_your_items') }}</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ core()->formatBasePrice($totalSales) }}</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::seller.dashboard_index.commission_earned') }}</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ core()->formatBasePrice($totalCommission) }}</p>
                <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::seller.dashboard_index.at_commissionrate_of_your', ['commissionRate' => $commissionRate]) }}</p>
            </div>
        </div>

        <div class="mt-4 rounded-lg border border-green-200 bg-emerald-50 p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-green-700">{{ trans('marketplace::seller.dashboard_index.available_balance_for_payout') }}</p>
                    <p class="mt-1 text-2xl font-bold text-green-800">{{ core()->formatBasePrice($balance['available']) }}</p>
                    <p class="mt-1 text-xs text-green-700">{{ trans('marketplace::seller.dashboard_index.sales_value_commission_value', ['sales' => core()->formatBasePrice($balance['sales']), 'commission' => core()->formatBasePrice($balance['commission']), 'payouts' => core()->formatBasePrice($balance['reserved'])]) }}</p>
                </div>

                <a href="{{ route('shop.marketplace.seller.payouts.index') }}" class="rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">{{ trans('marketplace::seller.dashboard_index.request_payout') }}</a>
            </div>
        </div>

        @if ($approvalRequired)
            <p class="mt-4 text-xs text-zinc-500">{{ trans('marketplace::seller.dashboard_index.new_products_need_administrator') }}</p>
        @endif

        @if ($checklist['pending_products'] || $checklist['low_stock'] || $checklist['unanswered_reviews'])
            <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-5">
                <h2 class="text-sm font-semibold text-amber-800">{{ trans('marketplace::seller.dashboard_index.action_required') }}</h2>
                <ul class="mt-2 list-disc pl-5 text-sm text-amber-700">
                    @if ($checklist['pending_products'])
                        <li>{{ trans('marketplace::seller.dashboard_index.pending_products_product_s', ['pending_products' => $checklist['pending_products']]) }} <a href="{{ route('shop.marketplace.seller.products.index') }}" class="underline">{{ trans('marketplace::seller.dashboard_index.view_products') }}</a></li>
                    @endif
                    @if ($checklist['low_stock'])
                        <li>{{ trans('marketplace::seller.dashboard_index.low_stock_product_s', ['low_stock' => $checklist['low_stock']]) }}</li>
                    @endif
                    @if ($checklist['unanswered_reviews'])
                        <li>{{ trans('marketplace::seller.dashboard_index.unanswered_reviews_review_s', ['unanswered_reviews' => $checklist['unanswered_reviews']]) }} <a href="{{ route('shop.marketplace.seller.reviews.index') }}" class="underline">{{ trans('marketplace::seller.dashboard_index.reply_now') }}</a></li>
                    @endif
                </ul>
            </div>
        @endif

        <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.dashboard_index.sales_last_period_days', ['period' => $period, 'value' => core()->formatBasePrice($revenuePeriod)]) }}</h2>

            <div class="flex gap-1 text-sm">
                @foreach ([7, 30, 90] as $days)
                    <a href="{{ route('shop.marketplace.seller.dashboard', ['period' => $days]) }}" class="rounded-md px-3 py-1.5 font-medium {{ $period === $days ? 'bg-blue-500 text-white' : 'border border-zinc-300 text-zinc-700 hover:bg-zinc-50' }}">{{ trans('marketplace::seller.dashboard_index.daysd', ['days' => $days]) }}</a>
                @endforeach
            </div>
        </div>

        <div class="mt-3 rounded-lg border border-zinc-200 bg-white p-5">
            <div class="flex h-32 items-end gap-1">
                @foreach ($revenueByDay as $day)
                    <div class="flex-1 rounded-t bg-blue-500" style="height: {{ max(2, round($day['revenue'] / $maxDayRevenue * 100)) }}%" title="{{ $day['day'] }}: {{ core()->formatBasePrice($day['revenue']) }} ({{ $day['orders'] }} orders)"></div>
                @endforeach
            </div>
            <p class="mt-2 text-xs text-zinc-500">{{ trans('marketplace::seller.dashboard_index.daily_revenue_after_discounts') }}</p>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div>
                <h2 class="text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.dashboard_index.orders_by_status_last', ['period' => $period]) }}</h2>
                @if (empty($ordersByStatus))
                    <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.dashboard_index.no_orders_yet') }}</p>
                @else
                    <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                                <tr><th class="px-4 py-3">{{ trans('marketplace::seller.products_index.status') }}</th><th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.orders') }}</th><th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.revenue') }}</th></tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 bg-white">
                                @foreach ($ordersByStatus as $row)
                                    <tr>
                                        <td class="px-4 py-3 capitalize">{{ str_replace('_', ' ', $row['status']) }}</td>
                                        <td class="px-4 py-3">{{ $row['orders'] }}</td>
                                        <td class="px-4 py-3">{{ core()->formatBasePrice($row['revenue']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <h2 class="mt-8 text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.dashboard_index.product_performance_last_period', ['period' => $period]) }}</h2>
                @if (empty($productPerformance))
                    <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.dashboard_index.no_products_yet') }}</p>
                @else
                    <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                                <tr><th class="px-4 py-3">{{ trans('marketplace::seller.products_index.product') }}</th><th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.views') }}</th><th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.sold') }}</th><th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.revenue') }}</th><th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.views_sale') }}</th></tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 bg-white">
                                @foreach ($productPerformance as $row)
                                    <tr>
                                        <td class="px-4 py-3">{{ $row['name'] }}</td>
                                        <td class="px-4 py-3">{{ $row['views'] }}</td>
                                        <td class="px-4 py-3">{{ $row['qty'] }}</td>
                                        <td class="px-4 py-3">{{ core()->formatBasePrice($row['revenue']) }}</td>
                                        <td class="px-4 py-3">{{ $row['conversion'] !== null ? $row['conversion'].'%' : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-2 text-xs text-zinc-500">{{ trans('marketplace::seller.dashboard_index.views_are_browser_page') }}</p>
                @endif
            </div>

            <div>
                <h2 class="text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.dashboard_index.low_stock_alerts') }}</h2>
                @if (empty($lowStock))
                    <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.dashboard_index.all_products_have_more') }}</p>
                @else
                    <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                                <tr><th class="px-4 py-3">{{ trans('marketplace::seller.products_index.product') }}</th><th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.left') }}</th></tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 bg-white">
                                @foreach ($lowStock as $row)
                                    <tr>
                                        <td class="px-4 py-3">{{ $row['name'] }}</td>
                                        <td class="px-4 py-3 font-semibold {{ $row['qty'] <= 0 ? 'text-red-600' : 'text-amber-600' }}">{{ $row['qty'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <h2 class="mt-8 text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.dashboard_index.payout_history') }}</h2>
                @if ($payoutHistory->isEmpty())
                    <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.dashboard_index.no_payout_requests_yet') }}</p>
                @else
                    <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                                <tr><th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.date') }}</th><th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.amount') }}</th><th class="px-4 py-3">{{ trans('marketplace::seller.products_index.status') }}</th></tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 bg-white">
                                @foreach ($payoutHistory as $payout)
                                    <tr>
                                        <td class="px-4 py-3">{{ $payout->created_at->format('Y-m-d') }}</td>
                                        <td class="px-4 py-3">{{ core()->formatBasePrice($payout->amount) }}</td>
                                        <td class="px-4 py-3 capitalize">{{ $payout->status }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <h2 class="mt-8 text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.dashboard_index.recent_reviews_on_your') }}</h2>
        @if ($recentReviews->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.dashboard_index.no_reviews_yet') }}</p>
        @else
            <div class="mt-3 space-y-3">
                @foreach ($recentReviews as $review)
                    <div class="rounded-lg border border-zinc-200 bg-white p-4">
                        <p class="text-sm"><span class="text-amber-500">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}</span> <span class="font-semibold">{{ $review->product->name ?? '' }}</span></p>
                        <p class="mt-1 text-sm text-zinc-700">{{ $review->comment }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $review->customer->first_name ?? $review->name }} · {{ $review->created_at->format('Y-m-d') }}</p>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('shop.marketplace.seller.reviews.index') }}" class="mt-3 inline-block text-sm text-blue-600 hover:underline">{{ trans('marketplace::seller.dashboard_index.view_all_reviews_reply') }}</a>
        @endif

        <h2 class="mt-8 text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.dashboard_index.recent_order_items') }}</h2>

        @if ($recentItems->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.dashboard_index.no_orders_yet') }}</p>
        @else
            <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.order') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.products_index.product') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.qty') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.total') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.commission') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white">
                        @foreach ($recentItems as $item)
                            <tr>
                                <td class="px-4 py-3">#{{ $item->order->increment_id ?? $item->order_id }}</td>
                                <td class="px-4 py-3">{{ $item->name }}</td>
                                <td class="px-4 py-3">{{ $item->qty_ordered }}</td>
                                <td class="px-4 py-3">{{ core()->formatBasePrice($item->base_total) }}</td>
                                <td class="px-4 py-3">{{ core()->formatBasePrice($item->commission_amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-shop::layouts>
