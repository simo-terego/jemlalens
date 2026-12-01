<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::operations.dashboard.operations_dashboard') }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::operations.dashboard.operations') }}</p>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500">{{ trans('marketplace::operations.dashboard.new_cases_today') }}</p>
            <p class="mt-1 text-2xl font-bold">{{ $todayNew }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500">{{ trans('marketplace::operations.dashboard.orders_today') }}</p>
            <p class="mt-1 text-2xl font-bold">{{ $todayCount }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500">{{ trans('marketplace::operations.dashboard.delivered_today') }}</p>
            <p class="mt-1 text-2xl font-bold">{{ $todayDelivered }}</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs uppercase text-gray-500">{{ trans('marketplace::operations.dashboard.total_cod_amount') }}</p>
            <p class="mt-1 text-2xl font-bold">{{ core()->formatBasePrice($totalCod) }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="font-semibold">{{ trans('marketplace::operations.dashboard.cod_cases_by_stage') }}</p>
            <ul class="mt-3 space-y-1 text-sm">
                @foreach (['new' => 'New', 'calling' => 'Calling', 'confirmed' => 'Confirmed', 'ready_to_ship' => 'Ready to ship', 'dispatched' => 'Dispatched', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered', 'returned' => 'Returned', 'cancelled' => 'Cancelled'] as $stage => $label)
                    <li class="flex justify-between">
                        <span>{{ $label }}</span>
                        <span class="font-semibold">{{ $byStage[$stage] ?? 0 }}</span>
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('admin.marketplace.operations.crm.queue') }}" class="mt-4 inline-block rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.dashboard.open_call_queue') }}</a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="font-semibold">{{ trans('marketplace::operations.dashboard.cash_in_hand_per') }}</p>
            @if (empty($cashInHand))
                <p class="mt-3 text-sm text-gray-600">{{ trans('marketplace::operations.dashboard.no_drivers_yet') }}</p>
            @else
                <ul class="mt-3 space-y-1 text-sm">
                    @foreach ($cashInHand as $row)
                        <li class="flex justify-between">
                            <span>{{ $row['driver']->name }}</span>
                            <span class="font-semibold">{{ core()->formatBasePrice($row['amount']) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
            <a href="{{ route('admin.marketplace.operations.settlement.index') }}" class="mt-4 inline-block rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.dashboard.cash_settlement') }}</a>
        </div>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
        <p class="font-semibold">{{ trans('marketplace::operations.dashboard.pos_registers') }}</p>
        @if ($registers->isEmpty())
            <p class="mt-3 text-sm text-gray-600">{{ trans('marketplace::operations.dashboard.no_registers_yet') }}</p>
        @else
            <ul class="mt-3 space-y-1 text-sm">
                @foreach ($registers as $register)
                    <li class="flex justify-between">
                        <span>{{ $register->name }} ({{ $register->status }})</span>
                        <span>{{ $register->opened_at?->format('Y-m-d H:i') }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
        <a href="{{ route('admin.marketplace.operations.pos.registers') }}" class="mt-4 inline-block rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.dashboard.pos_registers') }}</a>
        @if ($pendingHandovers->isNotEmpty())
            <p class="mt-4 text-sm font-semibold text-yellow-700">{{ trans('marketplace::operations.dashboard.count_handover_request_s', ['count' => $pendingHandovers->count()]) }}</p>
        @endif
    </div>
</x-admin::layouts>
