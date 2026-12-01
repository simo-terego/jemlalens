<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::souk.title') }}
    </x-slot:title>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ $task->product_name }}</p>
        <a href="{{ route('admin.marketplace.operations.souk.index') }}" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::souk.back') }}</a>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="mt-6 rounded-lg border border-gray-200 bg-white p-4 text-sm dark:border-gray-800 dark:bg-gray-900">
        <p><strong>{{ trans('marketplace::souk.sku') }}:</strong> {{ $task->sku ?? '—' }}</p>
        <p class="mt-1"><strong>{{ trans('marketplace::souk.status') }}:</strong> {{ trans('marketplace::souk.'.$task->status) }}</p>
        <p class="mt-1"><strong>{{ trans('marketplace::souk.quantity_needed') }}:</strong> {{ $task->quantity_needed }}</p>
        <p class="mt-1"><strong>{{ trans('marketplace::souk.price_paid') }}:</strong> {{ $task->price_paid !== null ? number_format($task->price_paid, 2) : '—' }}</p>
        <p class="mt-1"><strong>{{ trans('marketplace::souk.market') }}:</strong> {{ $task->source_market ?? '—' }}</p>
        @if ($task->refuse_reason)
            <p class="mt-1"><strong>{{ trans('marketplace::souk.refuse_reason') }}:</strong> {{ $task->refuse_reason }}</p>
        @endif
    </div>

    <div class="mt-6 flex flex-wrap gap-2">
        @if ($task->status === 'open')
            <form method="POST" action="{{ route('admin.marketplace.operations.souk.claim', $task->id) }}">
                @csrf
                <button type="submit" class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::souk.claim') }}</button>
            </form>
        @endif

        @if (! in_array($task->status, ['paid', 'cancelled']))
            <form method="POST" action="{{ route('admin.marketplace.operations.souk.cancel', $task->id) }}">
                @csrf
                <button type="submit" class="rounded-md bg-gray-600 px-3 py-1.5 text-xs font-semibold text-white">{{ trans('marketplace::souk.cancel') }}</button>
            </form>
        @endif
    </div>

    @if (in_array($task->status, ['claimed', 'open']))
        <form method="POST" action="{{ route('admin.marketplace.operations.souk.price', $task->id) }}" class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            @csrf
            <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::souk.record_price') }}</p>
            <div class="mt-3 flex flex-wrap gap-3">
                <input type="number" step="0.01" min="0" name="price_paid" required placeholder="{{ trans('marketplace::souk.price_paid') }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <input type="number" min="1" name="quantity" value="1" required placeholder="{{ trans('marketplace::souk.quantity') }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <input type="text" name="market" placeholder="{{ trans('marketplace::souk.market') }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-xs font-semibold text-white">{{ trans('marketplace::souk.record_price') }}</button>
            </div>
        </form>
    @endif

    @if ($task->status === 'price_recorded')
        <form method="POST" action="{{ route('admin.marketplace.operations.souk.verify', $task->id) }}" class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            @csrf
            <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::souk.verify_accept') }} / {{ trans('marketplace::souk.verify_refuse') }}</p>
            <div class="mt-3 flex flex-wrap gap-3">
                <input type="text" name="reason" placeholder="{{ trans('marketplace::souk.refuse_reason') }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <button type="submit" name="accept" value="1" class="rounded-md bg-green-600 px-4 py-2 text-xs font-semibold text-white">{{ trans('marketplace::souk.verify_accept') }}</button>
                <button type="submit" name="accept" value="0" class="rounded-md bg-red-600 px-4 py-2 text-xs font-semibold text-white">{{ trans('marketplace::souk.verify_refuse') }}</button>
            </div>
        </form>
    @endif

    @if ($task->status === 'verified')
        <form method="POST" action="{{ route('admin.marketplace.operations.souk.payment', $task->id) }}" class="mt-6 rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
            @csrf
            <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::souk.record_payment') }}</p>
            <div class="mt-3 flex flex-wrap gap-3">
                <input type="number" step="0.01" min="0" name="amount" value="{{ $task->price_paid }}" required placeholder="{{ trans('marketplace::souk.amount') }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <input type="text" name="method" value="cash" placeholder="{{ trans('marketplace::souk.method') }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <input type="text" name="note" placeholder="{{ trans('marketplace::souk.note') }}" class="rounded-md border border-gray-300 p-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-xs font-semibold text-white">{{ trans('marketplace::souk.record_payment') }}</button>
            </div>
        </form>
    @endif

    @if ($task->sourcing->isNotEmpty())
        <div class="mt-6">
            <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::souk.sourcing_lines') }}</p>
            <ul class="mt-2 space-y-2 text-sm text-gray-700 dark:text-gray-300">
                @foreach ($task->sourcing as $line)
                    <li>{{ $line->quantity }} × {{ number_format($line->price_paid, 2) }} MAD — {{ $line->market ?? '—' }} ({{ $line->bought_at?->format('Y-m-d H:i') ?? '—' }})</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($task->payments->isNotEmpty())
        <div class="mt-6">
            <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::souk.payments') }}</p>
            <ul class="mt-2 space-y-2 text-sm text-gray-700 dark:text-gray-300">
                @foreach ($task->payments as $payment)
                    <li>{{ number_format($payment->amount, 2) }} MAD — {{ $payment->method }} ({{ $payment->paid_at?->format('Y-m-d H:i') ?? '—' }})</li>
                @endforeach
            </ul>
        </div>
    @endif
</x-admin::layouts>
