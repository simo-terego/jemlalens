<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::operations.dispatch_shipments.shipments') }}
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::operations.dispatch_shipments.shipments') }}</p>
        <a href="{{ route('admin.marketplace.operations.dispatch.board') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.dispatch_shipments.dispatch_board') }}</a>
    </div>

    @if ($shipments->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::operations.dispatch_shipments.no_shipments_yet') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.tracking') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_queue.order') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.dispatch_shipments.courier_driver') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.dispatch_shipments.status') }}</th>
                        <th class="px-4 py-3">COD</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.dispatch_shipments.fee') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.dispatch_shipments.dispatched') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($shipments as $shipment)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $shipment->tracking_number ?? '—' }}</td>
                            <td class="px-4 py-3">#{{ $shipment->order?->increment_id }}</td>
                            <td class="px-4 py-3">{{ $shipment->driver?->name ?? $shipment->courier?->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ ucfirst(str_replace('_', ' ', $shipment->status)) }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($shipment->cod_amount) }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($shipment->delivery_fee) }}</td>
                            <td class="px-4 py-3">{{ $shipment->dispatched_at?->format('Y-m-d H:i') ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.marketplace.operations.dispatch.show', $shipment->id) }}" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.dispatch_shipments.view') }}</a>
                                    <a href="{{ route('admin.marketplace.operations.dispatch.label', $shipment->id) }}" target="_blank" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.dispatch_shipments.label') }}</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
