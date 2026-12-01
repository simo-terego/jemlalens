<x-shop::layouts>
    <x-slot:title>
        {{ $coupon ? trans('marketplace::seller.coupons_form.edit_coupon') : trans('marketplace::seller.coupons_form.new_coupon') }}
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ $coupon ? trans('marketplace::seller.coupons_form.edit_coupon') : trans('marketplace::seller.coupons_form.new_coupon') }}</h1>
        <p class="mt-1 text-sm text-zinc-500">{{ trans('marketplace::seller.coupons_form.the_discount_applies_only') }}</p>

        @if ($errors->any())
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $coupon ? route('shop.marketplace.seller.coupons.update', $coupon->id) : route('shop.marketplace.seller.coupons.store') }}" class="mt-6 space-y-5 rounded-lg border border-zinc-200 bg-white p-6">
            @csrf
            @if ($coupon)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.coupons_form.name') }}</label>
                <input type="text" name="name" id="name" required maxlength="255" value="{{ old('name', $coupon?->name) }}" placeholder="{{ trans('marketplace::seller.coupons_form.e_g_ramadan_10') }}" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="code" class="block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.coupons_form.coupon_code_optional') }}</label>
                <input type="text" name="code" id="code" maxlength="32" value="{{ old('code', $coupon?->code) }}" placeholder="{{ trans('marketplace::seller.coupons_form.e_g_argan10_leave') }}" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm uppercase">
                <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::seller.coupons_form.letters_numbers_dashes_and') }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="discount_type" class="block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.coupons_form.discount_type') }}</label>
                    <select name="discount_type" id="discount_type" required class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                        <option value="percent" @selected(old('discount_type', $coupon?->discount_type) === 'percent')>{{ trans('marketplace::seller.coupons_form.off') }}</option>
                        <option value="fixed" @selected(old('discount_type', $coupon?->discount_type) === 'fixed')>{{ trans('marketplace::seller.coupons_form.fixed_amount_mad') }}</option>
                    </select>
                </div>

                <div>
                    <label for="discount_value" class="block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.coupons_form.discount_value') }}</label>
                    <input type="number" name="discount_value" id="discount_value" required min="0.01" step="0.01" value="{{ old('discount_value', $coupon?->discount_value) }}" placeholder="10" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                    <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::seller.coupons_form.max_100_or_mad') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="starts_at" class="block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.coupons_form.starts_optional') }}</label>
                    <input type="datetime-local" name="starts_at" id="starts_at" value="{{ old('starts_at', $coupon?->starts_at?->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="ends_at" class="block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.coupons_form.ends_optional') }}</label>
                    <input type="datetime-local" name="ends_at" id="ends_at" value="{{ old('ends_at', $coupon?->ends_at?->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label for="usage_limit" class="block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.coupons_form.usage_limit_optional') }}</label>
                <input type="number" name="usage_limit" id="usage_limit" min="1" step="1" value="{{ old('usage_limit', $coupon?->usage_limit) }}" placeholder="{{ trans('marketplace::seller.coupons_form.unlimited') }}" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            </div>

            <div>
                <p class="block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.coupons_form.products_pick_at_least') }}</p>
                @if ($products->isEmpty())
                    <p class="mt-1 text-sm text-zinc-600">{{ trans('marketplace::seller.coupons_form.you_have_no_products') }}</p>
                @else
                    <div class="mt-2 max-h-64 space-y-2 overflow-y-auto rounded-md border border-zinc-200 p-3">
                        @php $selected = old('product_ids', $coupon?->products->pluck('id')->all() ?? []); @endphp
                        @foreach ($products as $product)
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="product_ids[]" value="{{ $product['id'] }}" @checked(in_array($product['id'], (array) $selected)) class="h-4 w-4">
                                <span>{{ $product['name'] }}</span>
                                <span class="text-xs text-zinc-500">{{ $product['sku'] }}@if ($product['price'] !== null) · {{ core()->formatBasePrice($product['price']) }}@endif</span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="flex gap-2">
                <button type="submit" class="rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">{{ $coupon ? trans('marketplace::seller.coupons_form.save_changes') : trans('marketplace::seller.coupons_form.create_coupon') }}</button>
                <a href="{{ route('shop.marketplace.seller.coupons.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.coupons_form.cancel') }}</a>
            </div>
        </form>
    </div>
</x-shop::layouts>
