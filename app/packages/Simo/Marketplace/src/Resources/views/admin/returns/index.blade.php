<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::admin.returns_index.cancel_return_requests') }}
    </x-slot:title>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::admin.returns_index.cancel_return_requests') }}</p>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($requests->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::admin.returns_index.no_requests_yet') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.returns_index.order') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.returns_index.customer') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.returns_index.type') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.returns_index.reason') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.status') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.payouts_index.requested') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($requests as $request)
                        <tr>
                            <td class="px-4 py-3 font-medium">#{{ $request->order?->increment_id ?? $request->order_id }}</td>
                            <td class="px-4 py-3">{{ $request->customer?->first_name }} {{ $request->customer?->last_name }}<br><span class="text-xs text-gray-500">{{ $request->customer?->email }}</span></td>
                            <td class="px-4 py-3">{{ $request->type === 'cancel' ? 'Cancel' : 'Return' }}</td>
                            <td class="px-4 py-3 max-w-xs">{{ $request->reason }}</td>
                            <td class="px-4 py-3">
                                @if ($request->status === 'approved')
                                    <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ trans('marketplace::admin.payouts_index.approved') }}</span>
                                @elseif ($request->status === 'rejected')
                                    <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">{{ trans('marketplace::admin.payouts_index.rejected') }}</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">{{ trans('marketplace::admin.payouts_index.pending') }}</span>
                                @endif
                                @if ($request->admin_note)
                                    <p class="mt-1 text-xs text-gray-500">{{ $request->admin_note }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $request->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                @if ($request->status === 'pending')
                                    <div class="flex justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.marketplace.returns.approve', $request->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">{{ trans('marketplace::admin.payouts_index.approve') }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.marketplace.returns.reject', $request->id) }}">
                                            @csrf
                                            <input type="hidden" name="admin_note" value="">
                                            <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">{{ trans('marketplace::admin.payouts_index.reject') }}</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $requests->links() }}</div>
    @endif
</x-admin::layouts>
