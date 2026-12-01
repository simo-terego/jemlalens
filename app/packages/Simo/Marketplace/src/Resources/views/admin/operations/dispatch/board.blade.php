<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::operations.dispatch_board.dispatch_board') }}
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::operations.dispatch_board.dispatch_board_ready_to') }}</p>
        <a href="{{ route('admin.marketplace.operations.dispatch.shipments') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.dispatch_board.all_shipments') }}</a>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($cases->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::operations.dispatch_board.no_orders_ready_to') }}</p>
    @else
        <form method="POST" action="{{ route('admin.marketplace.operations.dispatch.assign') }}" class="mt-6">
            @csrf
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-3"></th>
                            <th class="px-4 py-3">{{ trans('marketplace::operations.crm_queue.order') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.customer') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.phone') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.city') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.cod_amount') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                        @foreach ($cases as $case)
                            @php $address = $case->order?->shipping_address ?? $case->order?->billing_address; @endphp
                            <tr>
                                <td class="px-4 py-3"><input type="checkbox" name="case_ids[]" value="{{ $case->id }}" checked></td>
                                <td class="px-4 py-3 font-medium">#{{ $case->order?->increment_id }}</td>
                                <td class="px-4 py-3">{{ $case->order?->customer_first_name }} {{ $case->order?->customer_last_name }}</td>
                                <td class="px-4 py-3">{{ $address?->phone ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $case->city ?? '—' }}</td>
                                <td class="px-4 py-3">{{ core()->formatBasePrice($case->cod_amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex flex-wrap items-end gap-4">
                <div>
                    <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.dispatch_board.courier_external') }}</label>
                    <select name="courier_id" class="mt-1 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                        <option value="">—</option>
                        @foreach ($couriers as $courier)
                            <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.dispatch_board.driver_in_house') }}</label>
                    <select name="driver_id" class="mt-1 rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                        <option value="">—</option>
                        @foreach ($drivers as $driver)
                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white">{{ trans('marketplace::operations.dispatch_board.dispatch_selected') }}</button>
            </div>
            <p class="mt-2 text-xs text-gray-500">{{ trans('marketplace::operations.dispatch_board.choose_either_a_courier') }}</p>
        </form>
    @endif
</x-admin::layouts>
