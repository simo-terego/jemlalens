<x-admin::layouts>
    <x-slot:title>
        {{ trans('jemlalens::app.admin.guaranteed_orders.title') }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.guaranteed_orders.heading') }}</p>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-4 flex flex-wrap gap-2">
        <a
            href="{{ route('admin.jemlalens.guaranteed_orders.index') }}"
            class="rounded-full px-3 py-1 text-xs font-semibold {{ empty($filter) ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}"
        >
            {{ trans('jemlalens::app.admin.guaranteed_orders.filter_all') }}
        </a>

        @foreach ($statuses as $status)
            <a
                href="{{ route('admin.jemlalens.guaranteed_orders.index', ['status' => $status]) }}"
                class="rounded-full px-3 py-1 text-xs font-semibold {{ $filter === $status ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}"
            >
                {{ trans('jemlalens::app.admin.guaranteed_orders.'.$status) }}
            </a>
        @endforeach
    </div>

    @if ($orders->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('jemlalens::app.admin.guaranteed_orders.empty') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.guaranteed_orders.reference') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.guaranteed_orders.buyer') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.guaranteed_orders.supplier') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.guaranteed_orders.qty') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.guaranteed_orders.total') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.guaranteed_orders.status') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.guaranteed_orders.created') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($orders as $order)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $order->reference }}</td>
                            <td class="px-4 py-3">{{ $order->buyer_name }}</td>
                            <td class="px-4 py-3">{{ $order->supplier?->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $order->qty }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($order->total) }}</td>

                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $order->status === 'paid' ? 'bg-green-100 text-green-800' : ($order->status === 'delivered' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">{{ trans('jemlalens::app.admin.guaranteed_orders.'.$order->status) }}</span>
                            </td>

                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $order->created_at->format('Y-m-d H:i') }}</td>

                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.jemlalens.guaranteed_orders.show', $order->id) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">{{ trans('jemlalens::app.admin.guaranteed_orders.view') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
