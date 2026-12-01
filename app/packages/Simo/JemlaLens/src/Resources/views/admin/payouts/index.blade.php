<x-admin::layouts>
    <x-slot:title>
        {{ trans('jemlalens::app.admin.payouts.title') }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.payouts.heading') }}</p>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.payouts.total_owed') }}</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ core()->formatBasePrice($totalOwed) }}</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.payouts.total_paid') }}</p>
            <p class="mt-1 text-2xl font-bold text-green-600">{{ core()->formatBasePrice($totalPaid) }}</p>
        </div>
    </div>

    <p class="mt-8 text-base font-bold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.payouts.to_pay') }}</p>

    @if ($toPay->isEmpty())
        <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">{{ trans('jemlalens::app.admin.payouts.empty_to_pay') }}</p>
    @else
        <div class="mt-3 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.payouts.reference') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.payouts.supplier') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.payouts.amount_owed') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($toPay as $order)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $order->reference }}</td>
                            <td class="px-4 py-3">{{ $order->supplier?->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($order->qty * $order->unit_price) }}</td>

                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.jemlalens.payouts.pay', $order->id) }}">
                                    @csrf
                                    <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">{{ trans('jemlalens::app.admin.payouts.mark_paid') }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <p class="mt-8 text-base font-bold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.payouts.paid_list') }}</p>

    @if ($paid->isEmpty())
        <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">{{ trans('jemlalens::app.admin.payouts.empty_paid') }}</p>
    @else
        <div class="mt-3 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.payouts.reference') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.payouts.supplier') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.payouts.amount') }}</th>
                        <th class="px-4 py-3">{{ trans('jemlalens::app.admin.payouts.paid_at') }}</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($paid as $order)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $order->reference }}</td>
                            <td class="px-4 py-3">{{ $order->supplier?->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($order->qty * $order->unit_price) }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $order->paid_at?->format('Y-m-d H:i') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
