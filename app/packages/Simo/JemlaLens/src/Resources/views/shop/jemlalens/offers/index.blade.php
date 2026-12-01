<x-shop::layouts>
    <x-slot:title>
        {{ trans('jemlalens::app.catalog.offers') }} — JemlaLens
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-8">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('jemlalens::app.catalog.offers') }}</h1>

        <form method="GET" action="{{ route('shop.jemlalens.offers.index') }}" class="mt-6 flex flex-wrap items-end gap-3 rounded-lg border border-zinc-200 bg-white p-4">
            <div class="grow">
                <label for="q" class="block text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.catalog.search_placeholder') }}</label>
                <input
                    type="search"
                    name="q"
                    id="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="{{ trans('jemlalens::app.catalog.search_placeholder') }}"
                    class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label for="city" class="block text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.catalog.city') }}</label>
                <select name="city" id="city" class="mt-1 rounded-md border border-zinc-300 px-3 py-2 text-sm">
                    <option value="">{{ trans('jemlalens::app.catalog.all_cities') }}</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city }}" @selected(($filters['city'] ?? '') === $city)>{{ $city }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="min_qty" class="block text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.catalog.min_qty') }}</label>
                <input
                    type="number"
                    name="min_qty"
                    id="min_qty"
                    min="1"
                    value="{{ $filters['min_qty'] ?? '' }}"
                    class="mt-1 w-28 rounded-md border border-zinc-300 px-3 py-2 text-sm"
                >
            </div>

            <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                {{ trans('jemlalens::app.catalog.filter') }}
            </button>

            <a href="{{ route('shop.jemlalens.offers.index') }}" class="text-sm text-zinc-600 hover:underline">
                {{ trans('jemlalens::app.catalog.clear_filters') }}
            </a>
        </form>

        @if ($offers->isEmpty())
            <div class="mt-8 rounded-md bg-emerald-50 p-6 text-center text-sm text-emerald-800">
                {{ trans('jemlalens::app.catalog.no_offers') }}
            </div>
        @else
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($offers as $offer)
                    @include('jemlalens::shop.jemlalens.partials.offer-card', ['offer' => $offer])
                @endforeach
            </div>

            <div class="mt-8">
                {{ $offers->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</x-shop::layouts>
