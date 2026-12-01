<x-admin::layouts>
    <x-slot:title>
        {{ $courier ? 'Edit Courier' : 'Add Courier' }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ $courier ? 'Edit '.$courier->name : 'Add courier / driver' }}</p>

    @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $courier ? route('admin.marketplace.operations.couriers.update', $courier->id) : route('admin.marketplace.operations.couriers.store') }}" class="mt-6 max-w-xl space-y-4">
        @csrf
        @if ($courier)
            @method('PUT')
        @endif

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.couriers_form.type') }}</label>
            <select name="type" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                <option value="external" {{ ($courier?->type ?? 'external') === 'external' ? 'selected' : '' }}>{{ trans('marketplace::operations.couriers_form.external_courier') }}</option>
                <option value="driver" {{ ($courier?->type ?? '') === 'driver' ? 'selected' : '' }}>{{ trans('marketplace::operations.couriers_form.in_house_driver') }}</option>
            </select>
        </div>

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.crm_show.name') }}</label>
            <input type="text" name="name" value="{{ old('name', $courier?->name) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.couriers_form.code') }}</label>
            <input type="text" name="code" value="{{ old('code', $courier?->code) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
            @if (! $courier)
                <p class="mt-1 text-xs text-gray-500">{{ trans('marketplace::operations.couriers_form.external_codes_value_drivers', ['value' => implode(', ', $externalCodes)]) }}</p>
            @endif
        </div>

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.crm_show.phone') }}</label>
            <input type="text" name="phone" value="{{ old('phone', $courier?->phone) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div>
            <p class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.couriers_form.zone_rates_mad') }}</p>
            <div class="mt-1 grid grid-cols-4 gap-2">
                <div>
                    <label class="text-xs text-gray-500">{{ trans('marketplace::operations.couriers_form.casablanca') }}</label>
                    <input type="number" step="0.01" min="0" name="zone_rates[casablanca]" value="{{ old('zone_rates.casablanca', $courier?->zone_rates['casablanca'] ?? '') }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>
                <div>
                    <label class="text-xs text-gray-500">{{ trans('marketplace::operations.couriers_form.big_cities') }}</label>
                    <input type="number" step="0.01" min="0" name="zone_rates[big_cities]" value="{{ old('zone_rates.big_cities', $courier?->zone_rates['big_cities'] ?? '') }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>
                <div>
                    <label class="text-xs text-gray-500">{{ trans('marketplace::operations.couriers_form.north') }}</label>
                    <input type="number" step="0.01" min="0" name="zone_rates[north]" value="{{ old('zone_rates.north', $courier?->zone_rates['north'] ?? '') }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>
                <div>
                    <label class="text-xs text-gray-500">{{ trans('marketplace::operations.couriers_form.south') }}</label>
                    <input type="number" step="0.01" min="0" name="zone_rates[south]" value="{{ old('zone_rates.south', $courier?->zone_rates['south'] ?? '') }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>
            </div>
        </div>

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.couriers_form.carrier_api_url_external') }}</label>
            <input type="text" name="api_url" value="{{ old('api_url', $courier?->api_credentials['api_url'] ?? '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div>
            <label class="text-xs font-semibold uppercase text-gray-500">{{ trans('marketplace::operations.couriers_form.carrier_api_key_leave') }}</label>
            <input type="password" name="api_key" value="" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $courier?->is_active ?? true) ? 'checked' : '' }}>
            <label class="text-sm">{{ trans('marketplace::operations.couriers_form.active') }}</label>
        </div>

        <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white">{{ trans('marketplace::operations.couriers_form.save') }}</button>
    </form>
</x-admin::layouts>
