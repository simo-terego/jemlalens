<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::customer.dashboard_index.cancel_return_requests') }}
    </x-slot:title>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <a href="{{ route('shop.marketplace.customer.dashboard.index') }}" class="text-sm font-medium text-blue-600 hover:underline">{{ trans('marketplace::customer.follows_index.back_to_my_marketplace') }}</a>

        <h1 class="mt-4 text-2xl font-bold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.cancel_return_requests') }}</h1>
        <p class="mt-1 text-sm text-zinc-500">{{ trans('marketplace::customer.returns_index.ask_to_cancel_an') }}</p>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        @if ($requests->isEmpty())
            <p class="mt-6 text-sm text-zinc-600">{{ trans('marketplace::customer.returns_index.no_requests_yet') }}</p>
        @else
            <div class="mt-6 space-y-3">
                @foreach ($requests as $request)
                    <div class="rounded-lg border border-zinc-200 bg-white p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-sm font-semibold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.type_order_order', ['type' => $request->type === 'cancel' ? 'Cancellation' : 'Return', 'order' => $request->order?->increment_id ?? $request->order_id]) }}</p>
                            @if ($request->status === 'approved')
                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ trans('marketplace::customer.returns_index.approved') }}</span>
                            @elseif ($request->status === 'rejected')
                                <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">{{ trans('marketplace::customer.returns_index.rejected') }}</span>
                            @else
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">{{ trans('marketplace::customer.returns_index.pending') }}</span>
                            @endif
                        </div>
                        <p class="mt-2 text-sm text-zinc-700">{{ $request->reason }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $request->created_at->format('d M Y H:i') }}</p>
                        @if ($request->admin_note)
                            <p class="mt-2 rounded-md bg-zinc-50 px-3 py-2 text-sm text-zinc-700">{{ trans('marketplace::customer.returns_index.store_reply_admin_note', ['admin_note' => $request->admin_note]) }}</p>
                        @endif
                        @if ($request->order)
                            <a href="{{ route('shop.customers.account.orders.view', $request->order->id) }}" class="mt-2 inline-block text-sm text-blue-600 hover:underline">{{ trans('marketplace::customer.returns_index.view_order') }}</a>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $requests->links() }}</div>
        @endif
    </div>
</x-shop::layouts>
