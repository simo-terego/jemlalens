<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::promotions.edit.title', ['name' => $product->name]) }}
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::promotions.edit.title', ['name' => $product->name]) }}</p>

        <a href="{{ route('admin.marketplace.promotions.index') }}"
            class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">
            {{ trans('marketplace::promotions.edit.back') }}
        </a>
    </div>

    @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.marketplace.promotions.update', $product->id) }}" class="mt-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-lg border border-zinc-200 bg-white p-4">
            <p class="text-base font-semibold">{{ trans('marketplace::promotions.index.gift') }}</p>

            <label class="mt-3 flex items-center gap-2 text-sm">
                <input type="checkbox" name="eligible_as_gift" value="1" @checked(old('eligible_as_gift', $settings?->eligible_as_gift))>
                {{ trans('marketplace::promotions.edit.eligible_as_gift') }}
            </label>

            <label class="mt-2 flex items-center gap-2 text-sm">
                <input type="checkbox" name="gift_tier_1" value="1" @checked(old('gift_tier_1', $settings?->gift_tier_1))>
                {{ trans('marketplace::promotions.edit.gift_tier_1') }}
            </label>

            <label class="mt-2 flex items-center gap-2 text-sm">
                <input type="checkbox" name="gift_tier_2" value="1" @checked(old('gift_tier_2', $settings?->gift_tier_2))>
                {{ trans('marketplace::promotions.edit.gift_tier_2') }}
            </label>
        </div>

        <div class="rounded-lg border border-zinc-200 bg-white p-4">
            <p class="text-base font-semibold">{{ trans('marketplace::promotions.index.fbt') }}</p>

            <label class="mt-3 flex items-center gap-2 text-sm">
                <input type="checkbox" name="show_fbt" value="1" @checked(old('show_fbt', $settings?->show_fbt))>
                {{ trans('marketplace::promotions.edit.show_fbt') }}
            </label>

            <label class="mt-3 block text-sm font-medium">{{ trans('marketplace::promotions.edit.fbt_complementary') }}</label>
            <input type="text" name="fbt_complementary" value="{{ old('fbt_complementary', $settings?->fbt_complementary ? implode(',', $settings->fbt_complementary) : '') }}"
                class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            <p class="mt-1 text-xs text-gray-500">{{ trans('marketplace::promotions.edit.fbt_complementary_help') }}</p>
        </div>

        <div class="rounded-lg border border-zinc-200 bg-white p-4">
            <p class="text-base font-semibold">{{ trans('marketplace::promotions.index.deal') }}</p>

            <label class="mt-3 flex items-center gap-2 text-sm">
                <input type="checkbox" name="in_daily_deal" value="1" @checked(old('in_daily_deal', $settings?->in_daily_deal))>
                {{ trans('marketplace::promotions.edit.in_daily_deal') }}
            </label>

            <label class="mt-3 block text-sm font-medium">{{ trans('marketplace::promotions.edit.deal_ends_at') }}</label>
            <input type="datetime-local" name="deal_ends_at" value="{{ old('deal_ends_at', $settings?->deal_ends_at?->format('Y-m-d\TH:i')) }}"
                class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">

            <label class="mt-3 block text-sm font-medium">{{ trans('marketplace::promotions.edit.deal_limit') }}</label>
            <input type="number" min="1" name="deal_limit" value="{{ old('deal_limit', $settings?->deal_limit) }}"
                class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            <p class="mt-1 text-xs text-gray-500">{{ trans('marketplace::promotions.edit.deal_limit_help') }}</p>
        </div>

        <div class="rounded-lg border border-zinc-200 bg-white p-4">
            <p class="text-base font-semibold">{{ trans('marketplace::promotions.index.buy_two') }}</p>

            <label class="mt-3 flex items-center gap-2 text-sm">
                <input type="checkbox" name="buy_two_enabled" value="1" @checked(old('buy_two_enabled', $settings?->buy_two_enabled))>
                {{ trans('marketplace::promotions.edit.buy_two_enabled') }}
            </label>

            <label class="mt-2 flex items-center gap-2 text-sm">
                <input type="checkbox" name="buy_two_custom_terms" value="1" @checked(old('buy_two_custom_terms', $settings?->buy_two_custom_terms))>
                {{ trans('marketplace::promotions.edit.buy_two_custom_terms') }}
            </label>

            <div class="mt-3 grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-sm font-medium">{{ trans('marketplace::promotions.edit.buy_two_group_size') }}</label>
                    <input type="number" min="2" max="10" name="buy_two_group_size" value="{{ old('buy_two_group_size', $settings?->buy_two_group_size) }}"
                        class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium">{{ trans('marketplace::promotions.edit.buy_two_percent_off') }}</label>
                    <input type="number" min="0" max="100" name="buy_two_percent_off" value="{{ old('buy_two_percent_off', $settings?->buy_two_percent_off) }}"
                        class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium">{{ trans('marketplace::promotions.edit.buy_two_max_price') }}</label>
                    <input type="number" min="0" step="0.01" name="buy_two_max_price" value="{{ old('buy_two_max_price', $settings?->buy_two_max_price) }}"
                        class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-zinc-200 bg-white p-4">
            <p class="text-base font-semibold">{{ trans('marketplace::promotions.index.flags') }}</p>

            <label class="mt-3 flex items-center gap-2 text-sm">
                <input type="checkbox" name="low_stock_badge" value="1" @checked(old('low_stock_badge', $settings?->low_stock_badge))>
                {{ trans('marketplace::promotions.edit.low_stock_badge') }}
            </label>

            <label class="mt-2 flex items-center gap-2 text-sm">
                <input type="checkbox" name="free_delivery_eligible" value="1" @checked(old('free_delivery_eligible', $settings?->free_delivery_eligible ?? true))>
                {{ trans('marketplace::promotions.edit.free_delivery_eligible') }}
            </label>

            <label class="mt-2 flex items-center gap-2 text-sm">
                <input type="checkbox" name="coupon_tier_eligible" value="1" @checked(old('coupon_tier_eligible', $settings?->coupon_tier_eligible ?? true))>
                {{ trans('marketplace::promotions.edit.coupon_tier_eligible') }}
            </label>
        </div>

        <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            {{ trans('marketplace::promotions.edit.save') }}
        </button>
    </form>
</x-admin::layouts>
