@php $compact = $compact ?? false; @endphp

@if ($compact)
    <a href="{{ route('shop.marketplace.seller.shop', $seller->slug) }}" class="overflow-hidden rounded-lg border border-zinc-200 bg-white transition hover:shadow-md">
        @if ($seller->banner_path)
            <img src="{{ Storage::url($seller->banner_path) }}" alt="{{ $seller->shop_name }}" loading="lazy" class="h-24 w-full object-cover"> @else
            <div class="flex h-24 items-center justify-center bg-gradient-to-r from-teal-600 to-blue-600 text-2xl font-bold text-white">{{ mb_substr($seller->shop_name, 0, 1) }}</div>
        @endif
        <div class="flex items-center gap-3 p-4">
            @if ($seller->logo_path)
                <img src="{{ Storage::url($seller->logo_path) }}" alt="{{ $seller->shop_name }} logo" loading="lazy" class="h-10 w-10 shrink-0 rounded-full object-cover"> @else
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-lg font-bold text-zinc-500">{{ mb_substr($seller->shop_name, 0, 1) }}</div>
            @endif
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-zinc-800">
                    {{ $seller->shop_name }} @if ($seller->is_verified)
                        <span class="ml-1 inline-block rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-800">{{ trans('marketplace::sellers.verified') }}</span>
                    @endif
                </p>
                <p class="text-xs text-zinc-500">{{ $productsCount }} {{ trans('marketplace::shops.products') }}</p>
            </div>
        </div>
    </a>
@else
    <div class="rounded-lg border border-zinc-200 bg-white p-6">
        @if ($seller->logo_path)
            <img src="{{ Storage::url($seller->logo_path) }}" alt="{{ $seller->shop_name }} logo" loading="lazy" class="h-16 w-16 rounded-lg object-cover"> @endif

        <h2 class="mt-4 text-lg font-bold text-zinc-800">
            {{ $seller->shop_name }} @if ($seller->is_verified)
                <span class="ml-1 inline-block rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-800">{{ trans('marketplace::sellers.verified') }}</span>
            @endif
        </h2>

        @if ($seller->description)
            <p class="mt-2 text-sm text-zinc-600">{{ \Illuminate\Support\Str::limit($seller->description, 120) }}</p>
        @endif

        <p class="mt-2 text-xs text-zinc-500">{{ $productsCount }} {{ trans('marketplace::shops.products') }}</p>

        <a href="{{ route('shop.marketplace.seller.shop', $seller->slug) }}"
            class="mt-4 inline-block rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            {{ trans('marketplace::shops.visit_shop') }}
        </a>
    </div>
@endif
