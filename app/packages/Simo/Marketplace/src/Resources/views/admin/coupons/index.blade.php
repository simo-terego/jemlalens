<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::admin.coupons_index.seller_coupons') }}
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::admin.coupons_index.seller_coupons_2') }}</p>

        <a href="{{ route('admin.marketplace.promotions.index') }}"
            class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">
            {{ trans('marketplace::promotions.index.title') }}
        </a>
    </div>

    <p class="mt-1 text-sm text-gray-500">{{ trans('marketplace::admin.coupons_index.every_coupon_a_seller') }}</p>

    @if ($coupons->isEmpty())
        <p class="mt-6 text-sm text-gray-600">{{ trans('marketplace::admin.coupons_index.no_seller_coupons_yet') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-zinc-200">
            <table class="w-full bg-white text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.coupon') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.seller') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.code') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.discount') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.products') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.dates') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.used') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @foreach ($coupons as $coupon)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $coupon->name }}</td>
                            <td class="px-4 py-3">{{ $coupon->seller->shop_name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $coupon->code ?? '— auto' }}</td>
                            <td class="px-4 py-3">
                                @if ($coupon->discount_type === 'percent') {{ rtrim(rtrim(number_format($coupon->discount_value, 2), '0'), '.') }}% @else {{ rtrim(rtrim(number_format($coupon->discount_value, 2), '0'), '.') }} off @endif
                            </td>
                            <td class="px-4 py-3">{{ $coupon->products->pluck('sku')->join(', ') }}</td>
                            <td class="px-4 py-3 text-xs">
                                {{ $coupon->starts_at?->format('Y-m-d') ?? '—' }} → {{ $coupon->ends_at?->format('Y-m-d') ?? '—' }}
                            </td>
                            <td class="px-4 py-3">{{ $coupon->cartRule->times_used ?? 0 }}</td>
                            <td class="px-4 py-3">
                                @if ($coupon->isLive())
                                    <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700">{{ trans('marketplace::admin.coupons_index.live') }}</span>
                                @elseif (! $coupon->is_active)
                                    <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">{{ trans('marketplace::admin.coupons_index.off') }}</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700">{{ trans('marketplace::admin.coupons_index.scheduled_expired') }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $coupons->links() }}
        </div>
    @endif
</x-admin::layouts>
