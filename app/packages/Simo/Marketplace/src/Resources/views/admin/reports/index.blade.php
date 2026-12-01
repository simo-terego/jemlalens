<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::reports.title') }}
    </x-slot:title>

    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::reports.title') }}</p>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::reports.subtitle') }}</p>
        </div>

        <a href="{{ route('admin.marketplace.reports.export') }}"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            {{ trans('marketplace::reports.export_csv') }}
        </a>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500 dark:text-gray-400">{{ trans('marketplace::reports.sales_total') }}</p>
            <p class="mt-1 text-xl font-bold text-gray-800 dark:text-white">{{ core()->formatBasePrice($salesTotal) }}</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500 dark:text-gray-400">{{ trans('marketplace::reports.orders_count') }}</p>
            <p class="mt-1 text-xl font-bold text-gray-800 dark:text-white">{{ $ordersCount }}</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500 dark:text-gray-400">{{ trans('marketplace::reports.average_order') }}</p>
            <p class="mt-1 text-xl font-bold text-gray-800 dark:text-white">{{ core()->formatBasePrice($averageOrder) }}</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500 dark:text-gray-400">{{ trans('marketplace::reports.commission_total') }}</p>
            <p class="mt-1 text-xl font-bold text-gray-800 dark:text-white">{{ core()->formatBasePrice($commissionTotal) }}</p>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-bold text-gray-800 dark:text-white">{{ trans('marketplace::reports.cod_cases') }}</p>

            @if ($casesByStatus->isEmpty())
                <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::reports.no_cases') }}</p>
            @else
                <table class="mt-3 w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3">{{ trans('marketplace::reports.status') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::reports.orders_count') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($casesByStatus as $status => $count)
                            <tr>
                                <td class="px-4 py-3">{{ trans('marketplace::reports.status_'.$status) }}</td>
                                <td class="px-4 py-3 font-semibold">{{ $count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-bold text-gray-800 dark:text-white">{{ trans('marketplace::reports.cash_settlement') }}</p>

            <table class="mt-3 w-full text-left text-sm">
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    <tr>
                        <td class="px-4 py-3">{{ trans('marketplace::reports.collected_accepted') }}</td>
                        <td class="px-4 py-3 font-semibold">{{ core()->formatBasePrice($collectedAccepted) }}</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3">{{ trans('marketplace::reports.handed_over_pending') }}</td>
                        <td class="px-4 py-3 font-semibold">{{ core()->formatBasePrice($handedOverPending) }}</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3">{{ trans('marketplace::reports.handed_over_accepted') }}</td>
                        <td class="px-4 py-3 font-semibold">{{ core()->formatBasePrice($handedOverAccepted) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <p class="mt-8 text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::reports.recent_orders') }}</p>

    @if ($recentOrders->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::reports.no_orders') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::reports.order') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::reports.customer') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::reports.date') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::reports.status') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::reports.total') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td class="px-4 py-3 font-medium">#{{ $order->increment_id }}</td>
                            <td class="px-4 py-3">{{ $order->customer_email }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">{{ $order->status }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($order->grand_total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $recentOrders->links() }}</div>
    @endif
</x-admin::layouts>
