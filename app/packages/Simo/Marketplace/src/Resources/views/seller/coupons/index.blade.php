<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::seller.coupons_index.coupons') }}
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::seller.coupons_index.coupons_offers') }}</h1>
                <p class="mt-1 text-sm text-zinc-500">{{ trans('marketplace::seller.coupons_index.set_a_off_or') }}</p>
            </div>

            <a href="{{ route('shop.marketplace.seller.coupons.create') }}" class="rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::seller.coupons_index.new_coupon') }}</a>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        <div class="mt-6 flex gap-2 text-sm">
            <a href="{{ route('shop.marketplace.seller.dashboard') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.dashboard') }}</a>
            <a href="{{ route('shop.marketplace.seller.products.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.my_products_2') }}</a>
            <a href="{{ route('shop.marketplace.seller.orders.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.my_orders') }}</a>
            <a href="{{ route('shop.marketplace.seller.payouts.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.payouts') }}</a>
            <a href="{{ route('shop.marketplace.seller.coupons.index') }}" class="rounded-md bg-blue-500 px-4 py-2 font-medium text-white">{{ trans('marketplace::seller.coupons_index.coupons') }}</a>
            <a href="{{ route('shop.marketplace.seller.reviews.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.coupons_index.reviews') }}</a>
            <a href="{{ route('shop.marketplace.seller.settings.edit') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.coupons_index.store_settings') }}</a>
            <a href="{{ route('shop.marketplace.seller.import.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.import_products') }}</a>
        </div>

        @if ($coupons->isEmpty())
            <p class="mt-6 text-sm text-zinc-600">{{ trans('marketplace::seller.coupons_index.no_coupons_yet_create') }}</p>
        @else
            <div class="mt-6 overflow-x-auto rounded-lg border border-zinc-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.coupons_index.coupon') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.coupons_index.code') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.coupons_index.discount') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.coupons_index.products') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.coupons_index.dates') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.coupons_index.used') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.products_index.status') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.coupons_index.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white">
                        @foreach ($coupons as $coupon)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $coupon->name }}</td>
                                <td class="px-4 py-3">{{ $coupon->code ?? '— auto-applied' }}</td>
                                <td class="px-4 py-3">
                                    @if ($coupon->discount_type === 'percent') {{ rtrim(rtrim(number_format($coupon->discount_value, 2), '0'), '.') }}% @else {{ rtrim(rtrim(number_format($coupon->discount_value, 2), '0'), '.') }} off @endif
                                </td>
                                <td class="px-4 py-3">{{ $coupon->products->count() }}</td>
                                <td class="px-4 py-3 text-xs">
                                    {{ $coupon->starts_at?->format('Y-m-d') ?? '—' }} → {{ $coupon->ends_at?->format('Y-m-d') ?? '—' }}
                                </td>
                                <td class="px-4 py-3">{{ $coupon->cartRule->times_used ?? 0 }}</td>
                                <td class="px-4 py-3">
                                    @if ($coupon->isLive())
                                        <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700">{{ trans('marketplace::seller.coupons_index.live') }}</span>
                                    @elseif (! $coupon->is_active)
                                        <span class="rounded-full bg-zinc-100 px-2 py-1 text-xs font-medium text-zinc-600">{{ trans('marketplace::seller.coupons_index.off') }}</span>
                                    @else
                                        <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700">{{ trans('marketplace::seller.coupons_index.scheduled_expired') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('shop.marketplace.seller.coupons.edit', $coupon->id) }}" class="text-blue-600 hover:underline">{{ trans('marketplace::seller.products_index.edit') }}</a>
                                        <form method="POST" action="{{ route('shop.marketplace.seller.coupons.toggle', $coupon->id) }}">
                                            @csrf
                                            <button type="submit" class="text-blue-600 hover:underline">{{ $coupon->is_active ? trans('marketplace::seller.coupons_index.switch_off') : trans('marketplace::seller.coupons_index.switch_on') }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('shop.marketplace.seller.coupons.destroy', $coupon->id) }}" onsubmit="return confirm('{{ trans('marketplace::seller.coupons_index.delete_coupon_confirm') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">{{ trans('marketplace::seller.coupons_index.delete') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-shop::layouts>
