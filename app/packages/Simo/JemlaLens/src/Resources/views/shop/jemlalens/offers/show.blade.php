<x-shop::layouts>
    <x-slot:title>
        {{ $offer->localizedName() }} — JemlaLens
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-8">
        <a href="{{ route('shop.jemlalens.offers.index') }}" class="text-sm text-emerald-700 hover:underline">
            ← {{ trans('jemlalens::app.catalog.back_to_offers') }}
        </a>

        <div class="mt-4 grid gap-6 lg:grid-cols-2">
            <div class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
                @if ($offer->imageUrl())
                    <img
                        src="{{ $offer->imageUrl() }}"
                        alt="{{ $offer->localizedName() }}"
                        class="w-full rounded-md object-cover"
                    >
                @endif

                <h1 class="mt-4 text-2xl font-bold text-zinc-800">{{ $offer->localizedName() }}</h1>

                <p class="mt-2 text-sm text-zinc-600">
                    <a href="{{ route('shop.jemlalens.suppliers.show', ['slug' => $offer->supplier->slug]) }}" class="font-medium text-emerald-700 hover:underline">
                        {{ $offer->supplier->name }}
                    </a>
                    @if ($offer->supplier->city)
                        · {{ $offer->supplier->city }}
                    @endif
                    @if ($offer->supplier->isVerified())
                        · <span class="font-medium text-emerald-700">✓ {{ trans('jemlalens::app.catalog.verified') }}</span>
                    @endif
                </p>

                <p class="mt-4 text-2xl font-bold text-zinc-900">
                    {{ number_format($offer->wholesale_price, 2) }} MAD
                    <span class="text-base font-normal text-zinc-500">{{ trans('jemlalens::app.catalog.per_unit') }}</span>
                </p>

                <dl class="mt-4 space-y-1 text-sm text-zinc-600">
                    <div class="flex gap-2">
                        <dt class="font-medium text-zinc-700">{{ trans('jemlalens::app.catalog.min_order') }}:</dt>
                        <dd>{{ $offer->min_qty }} {{ trans('jemlalens::app.catalog.units') }}</dd>
                    </div>
                    <div class="flex gap-2">
                        <dt class="font-medium text-zinc-700">{{ trans('jemlalens::app.catalog.stock') }}:</dt>
                        <dd>{{ $offer->stock_qty }}</dd>
                    </div>
                    @if ($offer->valid_until)
                        <div class="flex gap-2">
                            <dt class="font-medium text-zinc-700">{{ trans('jemlalens::app.catalog.valid_until') }}:</dt>
                            <dd>{{ $offer->valid_until->format('Y-m-d') }}</dd>
                        </div>
                    @endif
                </dl>

                <p class="mt-4 text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.catalog.contact') }}</p>
                @include('jemlalens::shop.jemlalens.partials.supplier-contact', ['supplier' => $offer->supplier])
            </div>

            <div class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-zinc-800">{{ trans('jemlalens::app.order.title') }}</h2>

                <p class="mt-2 text-sm text-zinc-600">{{ trans('jemlalens::app.order.guaranteed_note') }}</p>

                <form method="POST" action="{{ route('shop.jemlalens.guaranteed-orders.store', ['id' => $offer->id]) }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="buyer_name" class="block text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.order.buyer_name') }}</label>
                        <input
                            type="text"
                            name="buyer_name"
                            id="buyer_name"
                            required
                            value="{{ old('buyer_name') }}"
                            class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm"
                        >
                    </div>

                    <div>
                        <label for="buyer_phone" class="block text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.order.buyer_phone') }}</label>
                        <input
                            type="tel"
                            name="buyer_phone"
                            id="buyer_phone"
                            required
                            value="{{ old('buyer_phone') }}"
                            class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm"
                        >
                    </div>

                    <div>
                        <label for="qty" class="block text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.order.qty') }}</label>
                        <input
                            type="number"
                            name="qty"
                            id="qty"
                            required
                            min="{{ $offer->min_qty }}"
                            max="{{ $offer->stock_qty }}"
                            value="{{ old('qty', $offer->min_qty) }}"
                            class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm"
                        >
                        <p class="mt-1 text-xs text-zinc-500">
                            {{ trans('jemlalens::app.catalog.min_order') }}: {{ $offer->min_qty }} {{ trans('jemlalens::app.catalog.units') }}
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="rounded-md bg-red-50 p-3 text-sm text-red-700">
                            <ul class="list-disc ps-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <p class="text-sm text-zinc-600">
                        {{ trans('jemlalens::app.order.handling_fee') }}: 20 MAD ·
                        {{ trans('jemlalens::app.order.unit_price') }}: {{ number_format($offer->wholesale_price, 2) }} MAD
                    </p>

                    <button
                        type="submit"
                        @disabled(! $offer->isActive())
                        class="w-full rounded-md bg-emerald-600 px-4 py-3 text-sm font-medium text-white hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-zinc-300"
                    >
                        {{ trans('jemlalens::app.order.place_order') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-shop::layouts>
