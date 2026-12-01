<x-shop::layouts>
    <x-slot:title>
        {{ $type === 'cancel' ? trans('marketplace::customer.returns_create.cancel_order') : trans('marketplace::customer.returns_create.return_order') }} #{{ $order->increment_id }}
    </x-slot:title>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <a href="{{ route('shop.customers.account.orders.view', $order->id) }}" class="text-sm font-medium text-blue-600 hover:underline">{{ trans('marketplace::customer.returns_create.larr_back_to_order', ['increment_id' => $order->increment_id]) }}</a>

        <h1 class="mt-4 text-2xl font-bold text-zinc-800">{{ $type === 'cancel' ? trans('marketplace::customer.returns_create.cancel_this_order') : trans('marketplace::customer.returns_create.return_this_order') }}</h1>

        @if ($type === 'cancel')
            <p class="mt-1 text-sm text-zinc-500">{{ trans('marketplace::customer.returns_create.the_order_has_not') }}</p>
        @else
            <p class="mt-1 text-sm text-zinc-500">{{ trans('marketplace::customer.returns_create.this_order_was_delivered') }}</p>
        @endif

        <div class="mt-6 rounded-lg border border-zinc-200 bg-white p-4">
            <p class="text-sm font-semibold text-zinc-800">{{ trans('marketplace::customer.returns_create.order_increment_id_value', ['increment_id' => $order->increment_id, 'value' => core()->formatBasePrice($order->grand_total)]) }}</p>
            <ul class="mt-2 space-y-1 text-sm text-zinc-600">
                @foreach ($order->items as $item)
                    <li>{{ $item->qty_ordered }} × {{ $item->name }}</li>
                @endforeach
            </ul>
        </div>

        <form method="POST" action="{{ route('shop.marketplace.customer.returns.store', $order->id) }}" class="mt-6 rounded-lg border border-zinc-200 bg-white p-4">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">

            <label class="block text-sm font-medium text-zinc-700">{{ trans('marketplace::customer.returns_create.reason') }}</label>
            <textarea name="reason" rows="4" required maxlength="1000" placeholder="{{ $type === 'cancel' ? trans('marketplace::customer.returns_create.reason_cancel_example') : trans('marketplace::customer.returns_create.reason_return_example') }}" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">{{ old('reason') }}</textarea>
            @error('reason')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror

            <button type="submit" class="mt-4 rounded-md bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::customer.returns_create.send_type_request', ['type' => $type === 'cancel' ? 'cancellation' : 'return']) }}</button>
        </form>
    </div>
</x-shop::layouts>
