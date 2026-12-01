<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::operations.couriers_index.couriers_drivers') }}
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::operations.couriers_index.couriers_drivers_2') }}</p>
        <a href="{{ route('admin.marketplace.operations.couriers.create') }}" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.couriers_index.add_courier_driver') }}</a>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($couriers->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::operations.couriers_index.no_couriers_yet_run') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.name') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.couriers_form.type') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.couriers_form.code') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.phone') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.couriers_form.zone_rates_mad') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::couriers.verified') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.couriers_form.active') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($couriers as $courier)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $courier->name }}</td>
                            <td class="px-4 py-3">{{ $courier->type }}</td>
                            <td class="px-4 py-3">{{ $courier->code }}</td>
                            <td class="px-4 py-3">{{ $courier->phone ?? '—' }}</td>
                            <td class="px-4 py-3">
                                @if ($courier->zone_rates) Casa {{ $courier->zone_rates['casablanca'] ?? '—' }} · Big {{ $courier->zone_rates['big_cities'] ?? '—' }} · North {{ $courier->zone_rates['north'] ?? '—' }} · South {{ $courier->zone_rates['south'] ?? '—' }} @else — @endif
                            </td>
                            <td class="px-4 py-3">{{ \Simo\Marketplace\Couriers\CourierAdapterFactory::isVerified($courier->code) ? trans('marketplace::couriers.verified') : trans('marketplace::couriers.unverified') }}</td>
                            <td class="px-4 py-3">{{ $courier->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.marketplace.operations.couriers.edit', $courier->id) }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.couriers_index.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.marketplace.operations.couriers.test', $courier->id) }}">
                                        @csrf
                                        <button type="submit" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::couriers.test') }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.marketplace.operations.couriers.toggle', $courier->id) }}">
                                        @csrf
                                        <button type="submit" class="rounded-md bg-yellow-500 px-3 py-1.5 text-xs font-semibold text-white">{{ $courier->is_active ? 'Deactivate' : 'Activate' }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
