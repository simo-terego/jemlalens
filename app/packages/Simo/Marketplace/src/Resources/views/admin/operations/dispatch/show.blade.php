<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::operations.dispatch_show.shipment_tracking_number', ['tracking_number' => $shipment->tracking_number]) }}
    </x-slot>

    @php $address = $order?->shipping_address ?? $order?->billing_address; @endphp

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::operations.dispatch_show.shipment_tracking_number', ['tracking_number' => $shipment->tracking_number ?? '—']) }}</p>
        <div class="flex gap-2">
            <a href="{{ route('admin.marketplace.operations.dispatch.label', $shipment->id) }}" target="_blank" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.dispatch_show.print_label') }}</a>
            <a href="{{ route('admin.marketplace.operations.dispatch.shipments') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.dispatch_board.all_shipments') }}</a>
        </div>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            <p class="font-semibold">{{ trans('marketplace::operations.dispatch_show.details') }}</p>
            <dl class="mt-3 space-y-1 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">{{ trans('marketplace::operations.crm_queue.order') }}</dt><dd>#{{ $order?->increment_id }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">{{ trans('marketplace::operations.crm_show.customer') }}</dt><dd>{{ $order?->customer_first_name }} {{ $order?->customer_last_name }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">{{ trans('marketplace::operations.crm_show.phone') }}</dt><dd>{{ $address?->phone ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">{{ trans('marketplace::operations.crm_show.city') }}</dt><dd>{{ $address?->city ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">{{ trans('marketplace::operations.dispatch_shipments.courier_driver') }}</dt><dd>{{ $shipment->driver?->name ?? $shipment->courier?->name ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">{{ trans('marketplace::operations.dispatch_shipments.status') }}</dt><dd>{{ ucfirst(str_replace('_', ' ', $shipment->status)) }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">{{ trans('marketplace::operations.crm_show.cod_amount') }}</dt><dd class="font-semibold">{{ core()->formatBasePrice($shipment->cod_amount) }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">{{ trans('marketplace::operations.dispatch_label.delivery_fee') }}</dt><dd>{{ core()->formatBasePrice($shipment->delivery_fee) }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">{{ trans('marketplace::operations.dispatch_shipments.dispatched') }}</dt><dd>{{ $shipment->dispatched_at?->format('Y-m-d H:i') ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">{{ trans('marketplace::operations.dispatch_show.delivered') }}</dt><dd>{{ $shipment->delivered_at?->format('Y-m-d H:i') ?? '—' }}</dd></div>
            </dl>

            <p class="mt-6 font-semibold">{{ trans('marketplace::operations.dispatch_show.tracking_timeline') }}</p>
            @if ($shipment->trackingEvents->isEmpty())
                <p class="mt-2 text-sm text-gray-600">{{ trans('marketplace::operations.dispatch_show.no_events_yet') }}</p>
            @else
                <ul class="mt-2 space-y-2 text-sm">
                    @foreach ($shipment->trackingEvents as $event)
                        <li class="flex justify-between gap-4 border-b border-gray-100 pb-2 dark:border-gray-800">
                            <span><strong>{{ ucfirst(str_replace('_', ' ', $event->status)) }}</strong>@if ($event->note) — {{ $event->note }}@endif</span>
                            <span class="text-gray-500">{{ $event->created_at->format('Y-m-d H:i') }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                <p class="font-semibold">{{ trans('marketplace::operations.dispatch_show.advance_shipment') }}</p>
                <form method="POST" action="{{ route('admin.marketplace.operations.dispatch.advance', $shipment->id) }}" class="mt-3 space-y-3">
                    @csrf
                    <div>
                        <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.crm_show.stage') }}</label>
                        <select name="stage" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                            <option value="out_for_delivery">{{ trans('marketplace::operations.dispatch_show.out_for_delivery') }}</option>
                            <option value="delivered">{{ trans('marketplace::operations.dispatch_show.delivered_proof_of_delivery') }}</option>
                            <option value="returned">{{ trans('marketplace::operations.dispatch_show.returned') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.crm_show.cod_cash_collected_required') }}</label>
                        <input type="number" step="0.01" min="0" name="cash_collected" value="{{ $shipment->cod_amount }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.crm_show.note') }}</label>
                        <input type="text" name="note" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    </div>
                    <button type="submit" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.dispatch_show.advance') }}</button>
                </form>
            </div>

            <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                <p class="font-semibold">{{ trans('marketplace::operations.dispatch_show.set_tracking_number_manually') }}</p>
                <form method="POST" action="{{ route('admin.marketplace.operations.dispatch.tracking', $shipment->id) }}" class="mt-3 flex gap-2">
                    @csrf
                    <input type="text" name="tracking_number" value="{{ $shipment->tracking_number }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    <button type="submit" class="rounded-md bg-gray-700 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.couriers_form.save') }}</button>
                </form>
            </div>
        </div>
    </div>
</x-admin::layouts>
