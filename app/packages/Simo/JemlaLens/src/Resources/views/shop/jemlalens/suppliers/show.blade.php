<x-shop::layouts>
    <x-slot:title>
        {{ $supplier->name }} — JemlaLens
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-8">
        <a href="{{ route('shop.jemlalens.suppliers.index') }}" class="text-sm text-emerald-700 hover:underline">
            ← {{ trans('jemlalens::app.catalog.back_to_suppliers') }}
        </a>

        <div class="mt-4 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-zinc-800">{{ $supplier->name }}</h1>
                    <p class="mt-1 text-sm text-zinc-600">
                        {{ trans('jemlalens::app.catalog.'.$supplier->type) }}
                        @if ($supplier->city)
                            · {{ $supplier->city }}
                        @endif
                    </p>
                </div>

                @if ($supplier->isVerified())
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-medium text-emerald-800">
                        ✓ {{ trans('jemlalens::app.catalog.verified') }}
                    </span>
                @else
                    <span class="rounded-full bg-zinc-100 px-3 py-1 text-sm font-medium text-zinc-600">
                        {{ trans('jemlalens::app.catalog.not_verified') }}
                    </span>
                @endif
            </div>

            @if ($supplier->rating > 0)
                <p class="mt-2 text-sm text-zinc-600">
                    {{ trans('jemlalens::app.catalog.rating') }}: {{ number_format($supplier->rating, 1) }} / 5
                </p>
            @endif

            <p class="mt-2 text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.catalog.contact') }}</p>
            @include('jemlalens::shop.jemlalens.partials.supplier-contact', ['supplier' => $supplier])
        </div>

        <h2 class="mt-8 text-xl font-bold text-zinc-800">{{ trans('jemlalens::app.catalog.supplier_offers') }}</h2>

        @if ($offers->isEmpty())
            <div class="mt-4 rounded-md bg-emerald-50 p-6 text-center text-sm text-emerald-800">
                {{ trans('jemlalens::app.catalog.no_offers') }}
            </div>
        @else
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($offers as $offer)
                    @include('jemlalens::shop.jemlalens.partials.offer-card', ['offer' => $offer])
                @endforeach
            </div>
        @endif

        <h2 class="mt-8 text-xl font-bold text-zinc-800">{{ trans('jemlalens::app.catalog.reviews') }}</h2>

        @if ($reviews->isEmpty())
            <p class="mt-4 text-sm text-zinc-600">{{ trans('jemlalens::app.catalog.no_reviews') }}</p>
        @else
            <ul class="mt-4 space-y-3">
                @foreach ($reviews as $review)
                    <li class="rounded-lg border border-zinc-200 bg-white p-4">
                        <p class="text-sm font-medium text-zinc-800">{{ $review->rating }} / 5</p>
                        @if ($review->comment)
                            <p class="mt-1 text-sm text-zinc-600">{{ $review->comment }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-shop::layouts>
