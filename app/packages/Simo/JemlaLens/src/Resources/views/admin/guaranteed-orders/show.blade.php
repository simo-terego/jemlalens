<x-admin::layouts>
    <x-slot:title>
        {{ trans('jemlalens::app.admin.guaranteed_orders.detail') }} — {{ $order->reference }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ $order->reference }}</p>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.guaranteed_orders.buyer') }}</dt><dd class="font-medium">{{ $order->buyer_name }} ({{ $order->buyer_phone }})</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.guaranteed_orders.supplier') }}</dt><dd class="font-medium">{{ $order->supplier?->name ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.guaranteed_orders.offer') }}</dt><dd class="font-medium">{{ $order->offer?->name ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.guaranteed_orders.qty') }}</dt><dd class="font-medium">{{ $order->qty }} × {{ core()->formatBasePrice($order->unit_price) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.guaranteed_orders.supplier_share') }}</dt><dd class="font-medium">{{ core()->formatBasePrice($order->qty * $order->unit_price) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.guaranteed_orders.total') }}</dt><dd class="font-medium">{{ core()->formatBasePrice($order->total) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.guaranteed_orders.courier') }}</dt><dd class="font-medium">{{ $order->courier ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.guaranteed_orders.tracking_no') }}</dt><dd class="font-medium">{{ $order->tracking_no ?? '—' }}</dd></div>

                @if ($order->paid_at)
                    <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.payouts.paid_at') }}</dt><dd class="font-medium">{{ $order->paid_at->format('Y-m-d H:i') }}</dd></div>
                @endif
            </dl>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.guaranteed_orders.timeline') }}</p>

            <ol class="mt-4 space-y-3">
                @foreach ($statuses as $index => $status)
                    <li class="flex items-center gap-3 text-sm">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $index < $order->statusIndex() ? 'bg-green-600 text-white' : ($index === $order->statusIndex() ? 'bg-emerald-600 text-white' : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-300') }}">{{ $index + 1 }}</span>

                        <span class="{{ $index <= $order->statusIndex() ? 'font-semibold text-gray-800 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}">{{ trans('jemlalens::app.admin.guaranteed_orders.'.$status) }}</span>
                    </li>
                @endforeach
            </ol>

            @if ($order->statusIndex() < count($statuses) - 1)
                <p class="mt-6 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.guaranteed_orders.change_status') }}</p>

                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach (array_slice($statuses, $order->statusIndex() + 1) as $nextStatus)
                        <form method="POST" action="{{ route('admin.jemlalens.guaranteed_orders.status', $order->id) }}">
                            @csrf
                            <input type="hidden" name="status" value="{{ $nextStatus }}">

                            <button type="submit" class="rounded-md bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">{{ trans('jemlalens::app.admin.guaranteed_orders.'.$nextStatus) }}</button>
                        </form>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.jemlalens.guaranteed_orders.tracking', $order->id) }}" class="mt-6 space-y-3 border-t border-gray-100 pt-4 dark:border-gray-800">
                @csrf

                <div>
                    <label class="text-xs font-semibold text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.guaranteed_orders.courier') }}</label>
                    <input type="text" name="courier" value="{{ $order->courier }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>

                <div>
                    <label class="text-xs font-semibold text-gray-500 dark:text-gray-400">{{ trans('jemlalens::app.admin.guaranteed_orders.tracking_no') }}</label>
                    <input type="text" name="tracking_no" value="{{ $order->tracking_no }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                </div>

                <button type="submit" class="rounded-md bg-gray-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-gray-900">{{ trans('jemlalens::app.admin.guaranteed_orders.save_tracking') }}</button>
            </form>
        </div>
    </div>
</x-admin::layouts>
