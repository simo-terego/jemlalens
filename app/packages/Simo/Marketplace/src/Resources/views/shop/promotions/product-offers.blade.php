@if ($deal)
    <div class="mt-4 rounded-md border border-zinc-200 bg-white p-4">
        <p class="text-sm font-medium text-zinc-800">
            {{ trans('marketplace::promotions.shop.deal_ends_in') }}
            <span data-deal-countdown="{{ $deal['ends_at']->toIso8601String() }}"></span>
        </p>
        @if ($deal['limit'])
            <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::promotions.shop.deal_limit', ['count' => $deal['limit']]) }}</p>
        @endif
    </div>
@endif

@if ($lowStockQty !== null)
    <p class="mt-4 inline-block rounded-md bg-amber-100 px-3 py-1.5 text-sm font-medium text-amber-700">
        {{ trans('marketplace::promotions.shop.only_left', ['count' => $lowStockQty]) }}
    </p>
@endif

@if (! empty($fbt['products']))
    <div class="mt-6 rounded-md border border-zinc-200 bg-white p-4">
        <p class="text-base font-medium text-zinc-800">{{ trans('marketplace::promotions.shop.fbt_title') }}</p>

        <ul class="mt-3 space-y-2">
            @foreach ($fbt['products'] as $complement)
                <li class="flex items-center justify-between gap-2 text-sm">
                    <a href="{{ route('shop.product_or_category.index', $complement->url_key) }}" class="text-zinc-700 hover:underline">
                        {{ $complement->name }}
                    </a>
                    <span class="font-medium text-zinc-800">{{ core()->formatBasePrice($complement->getTypeInstance()->getMinimalPrice()) }}</span>
                </li>
            @endforeach
        </ul>

        <p class="mt-3 flex justify-between text-sm text-zinc-700">
            <span>{{ trans('marketplace::promotions.shop.bundle_total') }}</span>
            <span class="font-medium text-zinc-800">{{ core()->formatBasePrice($fbt['total']) }}</span>
        </p>

        @if ($fbt['discount'] > 0)
            <p class="mt-1 text-sm text-zinc-700">{{ trans('marketplace::promotions.shop.bundle_save', ['value' => core()->formatBasePrice($fbt['discount'])]) }}</p>
        @endif

        <form method="POST" action="{{ route('shop.marketplace.promotions.bundle') }}" class="mt-3">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button type="submit" class="rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white">
                {{ trans('marketplace::promotions.shop.add_bundle') }}
            </button>
        </form>
    </div>
@endif

<script>
(function () {
    var el = document.querySelector('[data-deal-countdown]');

    if (! el) {
        return;
    }

    var endsAt = new Date(el.getAttribute('data-deal-countdown')).getTime();

    function tick() {
        var diff = endsAt - Date.now();

        if (diff <= 0) {
            el.textContent = '0:00:00';
            return;
        }

        var hours = Math.floor(diff / 3600000);
        var minutes = Math.floor(diff % 3600000 / 60000);
        var seconds = Math.floor(diff % 60000 / 1000);

        el.textContent = hours + ':' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
    }

    tick();
    setInterval(tick, 1000);
})();
</script>
