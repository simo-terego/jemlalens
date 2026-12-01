<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::operations.crm_queue.call_queue') }}
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::operations.call_queue') }}</p>
        <a href="{{ route('admin.marketplace.operations.crm.index') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.board') }}</a>
    </div>

    <div class="mt-4 flex gap-2">
        <a href="{{ route('admin.marketplace.operations.crm.queue') }}"
            class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $atRiskOnly ? 'border border-gray-300 bg-white text-gray-700 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300' : 'bg-blue-600 text-white' }}">{{ trans('marketplace::operations.all_calls') }}</a>
        <a href="{{ route('admin.marketplace.operations.crm.queue', ['at_risk' => 1]) }}"
            class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $atRiskOnly ? 'bg-red-600 text-white' : 'border border-gray-300 bg-white text-gray-700 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300' }}">{{ trans('marketplace::operations.at_risk_only') }}</a>
    </div>

    @if ($cases->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::operations.crm_queue.no_cases_waiting_for') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_queue.order') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.customer') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.phone') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.city') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_queue.amount') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_queue.attempts') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_queue.risk') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_queue.placed') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($cases as $case)
                        @php $address = $case->order?->shipping_address ?? $case->order?->billing_address; @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium">#{{ $case->order?->increment_id }}</td>
                            <td class="px-4 py-3">{{ $case->order?->customer_first_name }} {{ $case->order?->customer_last_name }}</td>
                            <td class="px-4 py-3">{{ $address?->phone ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $case->city ?? '—' }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($case->cod_amount) }}</td>
                            <td class="px-4 py-3">{{ $case->call_attempts }}</td>
                            <td class="px-4 py-3">
                                @if ($case->at_risk)
                                    <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-700 dark:bg-red-900 dark:text-red-200">{{ trans('marketplace::operations.at_risk') }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $case->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.marketplace.operations.crm.show', $case->id) }}" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.crm_queue.open') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
