<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::admin.payouts_index.payouts') }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::admin.payouts_index.payout_requests') }}</p>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($payouts->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::admin.payouts_index.no_payout_requests_yet') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.seller') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.payouts_index.amount') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.status') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.payouts_index.requested') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($payouts as $payout)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $payout->seller?->shop_name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($payout->amount) }}</td>
                            <td class="px-4 py-3">
                                @if ($payout->status === 'paid')
                                    <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ trans('marketplace::admin.payouts_index.paid') }}</span>
                                @elseif ($payout->status === 'approved')
                                    <span class="rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">{{ trans('marketplace::admin.payouts_index.approved') }}</span>
                                @elseif ($payout->status === 'rejected')
                                    <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">{{ trans('marketplace::admin.payouts_index.rejected') }}</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">{{ trans('marketplace::admin.payouts_index.pending') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $payout->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    @if ($payout->status === 'pending')
                                        <form method="POST" action="{{ route('admin.marketplace.payouts.approve', $payout->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">{{ trans('marketplace::admin.payouts_index.approve') }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.marketplace.payouts.reject', $payout->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">{{ trans('marketplace::admin.payouts_index.reject') }}</button>
                                        </form>
                                    @endif

                                    @if ($payout->status === 'approved')
                                        <form method="POST" action="{{ route('admin.marketplace.payouts.pay', $payout->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::admin.payouts_index.mark_paid') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin::layouts>
