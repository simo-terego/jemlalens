<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::customers.title') }}
    </x-slot:title>

    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::customers.title') }}</p>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::customers.subtitle') }}</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.marketplace.returns.index') }}"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                {{ trans('marketplace::customers.returns') }}
            </a>

            <a href="{{ route('admin.configuration.index', ['sales', 'marketplace']) }}"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                {{ trans('marketplace::customers.loyalty_settings') }}
            </a>
        </div>
    </div>

    <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
        @if ($loyaltyEnabled)
            {{ trans('marketplace::customers.earn_rate', ['mad' => $earnMadPerPoint]) }} ·
            {{ trans('marketplace::customers.redeem_rate', ['points' => $redeemPoints, 'value' => $redeemValue]) }}
        @else
            {{ trans('marketplace::customers.disabled') }}
        @endif
    </div>

    @if ($customers->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::customers.empty') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::customers.customer') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::customers.email') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::customers.points') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::customers.joined') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($customers as $customer)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $customer->first_name }} {{ $customer->last_name }}</td>
                            <td class="px-4 py-3">{{ $customer->email }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $balances->get($customer->id, 0) }}</td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $customer->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $customers->links() }}</div>
    @endif
</x-admin::layouts>
