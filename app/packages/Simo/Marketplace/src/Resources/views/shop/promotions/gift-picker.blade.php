<div class="mt-4 rounded-md border border-zinc-200 bg-white p-4">
    @if (($applied['free_delivery_remaining'] ?? 0) > 0)
        <p class="text-sm text-zinc-700">
            {{ trans('marketplace::promotions.shop.free_delivery_more', ['amount' => core()->formatBasePrice($applied['free_delivery_remaining'])]) }}
        </p>
    @else
        <p class="text-sm font-medium text-zinc-800">{{ trans('marketplace::promotions.shop.free_delivery_unlocked') }}</p>
    @endif

    @if (! empty($applied['breakdown']))
        <p class="mt-3 text-sm font-medium text-zinc-800">{{ trans('marketplace::promotions.shop.applied_promotions') }}</p>
        <ul class="mt-1 space-y-1 text-sm text-zinc-700">
            @foreach ($applied['breakdown'] as $key => $amount)
                <li class="flex justify-between gap-2">
                    <span>{{ trans('marketplace::promotions.shop.'.$key) }}</span>
                    <span>− {{ core()->formatBasePrice($amount) }}</span>
                </li>
            @endforeach
        </ul>
    @endif

    @php $pickedGiftId = (int) ($applied['gift_product_id'] ?? 0); @endphp

    @if ($pickedGiftId > 0)
        @php $picked = collect($giftOptions)->firstWhere(fn ($o) => (int) $o['product']->id === $pickedGiftId); @endphp
        <p class="mt-3 text-sm text-zinc-700">
            {{ trans('marketplace::promotions.shop.gift_picked', ['name' => $picked['product']->name ?? ('#'.$pickedGiftId)]) }}
        </p>
        <form method="POST" action="{{ route('shop.marketplace.promotions.gift.remove') }}" class="mt-2">
            @csrf
            <button type="submit" class="text-sm font-medium text-red-600 hover:underline">{{ trans('marketplace::promotions.shop.remove_gift') }}</button>
        </form>
    @elseif (! empty($giftOptions))
        <p class="mt-3 text-sm font-medium text-zinc-800">{{ trans('marketplace::promotions.shop.gift_title') }}</p>

        <ul class="mt-2 space-y-2">
            @foreach ($giftOptions as $option)
                <li class="flex items-center justify-between gap-2 rounded-md border border-zinc-200 p-2">
                    <span class="text-sm text-zinc-700">
                        {{ $option['product']->name }}
                        <span class="text-xs text-zinc-500">· {{ trans('marketplace::promotions.shop.gift_tier', ['tier' => $option['tier']]) }}</span>
                    </span>
                    <form method="POST" action="{{ route('shop.marketplace.promotions.gift') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $option['product']->id }}">
                        <button type="submit" class="rounded-md bg-blue-500 px-3 py-1.5 text-sm font-semibold text-white">
                            {{ trans('marketplace::promotions.shop.pick_gift') }}
                        </button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</div>
