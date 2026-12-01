<div class="overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-sm">
    @if ($offer->imageUrl())
        <a href="{{ route('shop.jemlalens.offers.show', ['id' => $offer->id]) }}">
            <img
                src="{{ $offer->imageUrl() }}"
                alt="{{ $offer->localizedName() }}"
                class="h-44 w-full object-cover"
                loading="lazy"
            >
        </a>
    @endif

    <div class="p-4">
        <h3 class="text-base font-semibold text-zinc-800">
            <a href="{{ route('shop.jemlalens.offers.show', ['id' => $offer->id]) }}">
                {{ $offer->localizedName() }}
            </a>
        </h3>

        <p class="mt-1 text-sm text-zinc-600">
            <a href="{{ route('shop.jemlalens.suppliers.show', ['slug' => $offer->supplier->slug]) }}" class="hover:underline">
                {{ $offer->supplier->name }}
            </a>
            @if ($offer->supplier->city)
                · {{ $offer->supplier->city }}
            @endif
            @if ($offer->supplier->isVerified())
                · <span class="font-medium text-emerald-700">✓ {{ trans('jemlalens::app.catalog.verified') }}</span>
            @endif
        </p>

        <p class="mt-3 text-lg font-bold text-zinc-900">
            {{ number_format($offer->wholesale_price, 2) }} MAD
            <span class="text-sm font-normal text-zinc-500">{{ trans('jemlalens::app.catalog.per_unit') }}</span>
        </p>

        <p class="mt-1 text-sm text-zinc-600">
            {{ trans('jemlalens::app.catalog.min_order') }}: {{ $offer->min_qty }} {{ trans('jemlalens::app.catalog.units') }}
            · {{ trans('jemlalens::app.catalog.stock') }}: {{ $offer->stock_qty }}
        </p>

        @isset($score)
            <p class="mt-2 text-sm font-medium text-emerald-700">
                {{ trans('jemlalens::app.search.match_score', ['percent' => (int) round($score * 100)]) }}
            </p>
        @endisset

        <a
            href="{{ route('shop.jemlalens.offers.show', ['id' => $offer->id]) }}"
            class="mt-4 inline-block rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700"
        >
            {{ trans('jemlalens::app.catalog.view_offer') }}
        </a>
    </div>
</div>
