<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::seller.products_index.payouts') }}
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::seller.products_index.payouts') }}</h1>
        <p class="mt-1 text-sm text-zinc-500">{{ trans('marketplace::seller.payouts_index.request_a_payout_of') }}</p>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-6 flex gap-2 text-sm">
            <a href="{{ route('shop.marketplace.seller.dashboard') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.dashboard') }}</a>
            <a href="{{ route('shop.marketplace.seller.products.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.my_products_2') }}</a>
            <a href="{{ route('shop.marketplace.seller.orders.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.my_orders') }}</a>
            <a href="{{ route('shop.marketplace.seller.payouts.index') }}" class="rounded-md bg-blue-500 px-4 py-2 font-medium text-white">{{ trans('marketplace::seller.products_index.payouts') }}</a>
            <a href="{{ route('shop.marketplace.seller.import.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.import_products') }}</a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::seller.payouts_index.available_balance') }}</p>
                <p class="mt-1 text-2xl font-bold text-green-700">{{ core()->formatBasePrice($balance['available']) }}</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::seller.payouts_index.total_sales') }}</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ core()->formatBasePrice($balance['sales']) }}</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::seller.dashboard_index.commission') }}</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ core()->formatBasePrice($balance['commission']) }}</p>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::seller.payouts_index.already_paid_out') }}</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ core()->formatBasePrice($balance['paid']) }}</p>
            </div>
        </div>

        <div class="mt-8 rounded-lg border border-zinc-200 bg-white p-5">
            <h2 class="text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.payouts_index.request_a_payout') }}</h2>

            @if ($balance['available'] <= 0)
                <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.payouts_index.no_balance_available_yet') }}</p>
            @else
                <form method="POST" action="{{ route('shop.marketplace.seller.payouts.store') }}" class="mt-4 flex max-w-md items-end gap-3">
                    @csrf

                    <div class="flex-1">
                        <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.payouts_index.amount_mad') }}</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $balance['available'] }}" name="amount" value="{{ old('amount', $balance['available']) }}" required
                            class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    </div>

                    <button type="submit" class="rounded-md bg-blue-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::seller.dashboard_index.request_payout') }}</button>
                </form>

                <p class="mt-2 text-xs text-zinc-500">{{ trans('marketplace::seller.payouts_index.maximum_value_pending_and', ['value' => core()->formatBasePrice($balance['available'])]) }}</p>
            @endif
        </div>

        <h2 class="mt-8 text-lg font-semibold text-zinc-800">{{ trans('marketplace::seller.dashboard_index.payout_history') }}</h2>

        @if ($payouts->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.dashboard_index.no_payout_requests_yet') }}</p>
        @else
            <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.payouts_index.requested') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.dashboard_index.amount') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.products_index.status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white">
                        @foreach ($payouts as $payout)
                            <tr>
                                <td class="px-4 py-3">{{ $payout->created_at->format('Y-m-d H:i') }}</td>
                                <td class="px-4 py-3 font-medium">{{ core()->formatBasePrice($payout->amount) }}</td>
                                <td class="px-4 py-3">
                                    @if ($payout->status === 'paid')
                                        <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ trans('marketplace::seller.payouts_index.paid') }}</span>
                                    @elseif ($payout->status === 'approved')
                                        <span class="rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">{{ trans('marketplace::seller.products_index.approved') }}</span>
                                    @elseif ($payout->status === 'rejected')
                                        <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">{{ trans('marketplace::seller.payouts_index.rejected') }}</span>
                                    @else
                                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">{{ trans('marketplace::seller.payouts_index.pending') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-shop::layouts>
