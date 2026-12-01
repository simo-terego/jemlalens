<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::shops.title') }}
    </x-slot:title>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-3xl font-bold text-zinc-800">{{ trans('marketplace::shops.title') }}</h1>
        <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::shops.subtitle') }}</p>

        <form method="GET" action="{{ route('shop.marketplace.shops.index') }}" class="mt-6 flex gap-2">
            <label for="shop-search" class="sr-only">{{ trans('marketplace::shops.search_label') }}</label>
            <input id="shop-search" type="search" name="q" value="{{ $search ?? '' }}"
                placeholder="{{ trans('marketplace::shops.search_placeholder') }}"
                class="w-full max-w-md rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                {{ trans('marketplace::shops.search_button') }}
            </button>
        </form>

        @if ($sellers->isEmpty())
            <p class="mt-8 text-sm text-zinc-600">
                {{ ($search ?? '') !== '' ? trans('marketplace::shops.no_results') : trans('marketplace::shops.empty') }}
            </p>
        @else
            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($sellers as $seller)
                    @include('marketplace::shop.partials.store-card', [
                        'seller' => $seller,
                        'productsCount' => $productCounts->get($seller->id, 0),
                    ])
                @endforeach
            </div>

            <div class="mt-8">{{ $sellers->appends(['q' => $search ?? ''])->links() }}</div>
        @endif
    </div>
</x-shop::layouts>
