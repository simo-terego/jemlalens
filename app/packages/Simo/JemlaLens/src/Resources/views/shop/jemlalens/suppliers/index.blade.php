<x-shop::layouts>
    <x-slot:title>
        {{ trans('jemlalens::app.catalog.suppliers') }} — JemlaLens
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-8">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('jemlalens::app.catalog.suppliers') }}</h1>

        <form method="GET" action="{{ route('shop.jemlalens.suppliers.index') }}" class="mt-6 flex flex-wrap items-end gap-3 rounded-lg border border-zinc-200 bg-white p-4">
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
                <label for="type" class="block text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.catalog.type') }}</label>
                <select name="type" id="type" class="mt-1 rounded-md border border-zinc-300 px-3 py-2 text-sm">
                    <option value="">{{ trans('jemlalens::app.catalog.all_types') }}</option>
                    <option value="wholesaler" @selected(($filters['type'] ?? '') === 'wholesaler')>{{ trans('jemlalens::app.catalog.wholesaler') }}</option>
                    <option value="factory" @selected(($filters['type'] ?? '') === 'factory')>{{ trans('jemlalens::app.catalog.factory') }}</option>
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

            <a href="{{ route('shop.jemlalens.suppliers.index') }}" class="text-sm text-zinc-600 hover:underline">
                {{ trans('jemlalens::app.catalog.clear_filters') }}
            </a>
        </form>

        @if ($suppliers->isEmpty())
            <div class="mt-8 rounded-md bg-emerald-50 p-6 text-center text-sm text-emerald-800">
                {{ trans('jemlalens::app.catalog.no_suppliers') }}
            </div>
        @else
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($suppliers as $supplier)
                    <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="text-lg font-semibold text-zinc-800">
                                <a href="{{ route('shop.jemlalens.suppliers.show', ['slug' => $supplier->slug]) }}" class="hover:underline">
                                    {{ $supplier->name }}
                                </a>
                            </h2>

                            @if ($supplier->isVerified())
                                <span class="shrink-0 rounded-full bg-emerald-100 px-2 py-1 text-xs font-medium text-emerald-800">
                                    ✓ {{ trans('jemlalens::app.catalog.verified') }}
                                </span>
                            @endif
                        </div>

                        <p class="mt-1 text-sm text-zinc-600">
                            {{ trans('jemlalens::app.catalog.'.$supplier->type) }}
                            @if ($supplier->city)
                                · {{ $supplier->city }}
                            @endif
                        </p>

                        @if ($supplier->rating > 0)
                            <p class="mt-1 text-sm text-zinc-600">
                                {{ trans('jemlalens::app.catalog.rating') }}: {{ number_format($supplier->rating, 1) }} / 5
                            </p>
                        @endif

                        <p class="mt-2 text-sm text-zinc-600">
                            {{ trans('jemlalens::app.catalog.offers_count', ['count' => $supplier->active_offers_count]) }}
                            @if ($supplier->lowestPrice() !== null)
                                · {{ trans('jemlalens::app.catalog.from_price', ['price' => number_format($supplier->lowestPrice(), 2)]) }}
                            @endif
                        </p>

                        <a
                            href="{{ route('shop.jemlalens.suppliers.show', ['slug' => $supplier->slug]) }}"
                            class="mt-4 inline-block rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700"
                        >
                            {{ trans('jemlalens::app.catalog.view_profile') }}
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $suppliers->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</x-shop::layouts>
