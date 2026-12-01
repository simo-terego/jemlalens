<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::operations.pos_held.held_carts') }}
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::operations.pos_held.held_carts_approvals') }}</p>
        <a href="{{ route('admin.marketplace.operations.pos.sale') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.pos_held.back_to_sale') }}</a>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($held->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::operations.pos_held.no_held_carts') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.pos_held.cashier') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.dispatch_shipments.status') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.items') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.pos_held.discount') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.crm_show.note') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::operations.pos_held.held_at') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($held as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium">#{{ $item->id }}</td>
                            <td class="px-4 py-3">{{ trans('marketplace::operations.pos_held.admin_cashier_id', ['cashier_id' => $item->cashier_id]) }}</td>
                            <td class="px-4 py-3">{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
                            <td class="px-4 py-3">{{ count($item->snapshot['items'] ?? []) }}</td>
                            <td class="px-4 py-3">{{ core()->formatBasePrice($item->snapshot['discount'] ?? 0) }}</td>
                            <td class="px-4 py-3">{{ $item->note ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $item->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    @if ($item->status === 'held')
                                        <form method="POST" action="{{ route('admin.marketplace.operations.pos.resume', $item->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.pos_held.resume') }}</button>
                                        </form>
                                    @endif
                                    @if ($item->status === 'pending_approval')
                                        <form method="POST" action="{{ route('admin.marketplace.operations.pos.approve', $item->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.pos_held.approve') }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.marketplace.operations.pos.reject', $item->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::operations.pos_held.reject') }}</button>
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
