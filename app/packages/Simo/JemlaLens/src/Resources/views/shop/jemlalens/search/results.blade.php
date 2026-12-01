<x-shop::layouts>
    <x-slot:title>
        {{ trans('jemlalens::app.search.results_title') }} — JemlaLens
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-8">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('jemlalens::app.search.results_title') }}</h1>

        @if ($search && $search->imageUrl())
            <div class="mt-4">
                <p class="text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.search.uploaded_image') }}</p>
                <img src="{{ $search->imageUrl() }}" alt="" class="mt-2 h-32 w-auto rounded-md border border-zinc-200 object-cover">
            </div>
        @endif

        @if ($query)
            <p class="mt-2 text-sm text-zinc-600">“{{ $query }}”</p>
        @endif

        @if ($results->isEmpty())
            <div class="mt-8 rounded-md bg-emerald-50 p-6 text-center text-sm text-emerald-800">
                @if (\Simo\JemlaLens\Models\WholesaleOffer::where('status', \Simo\JemlaLens\Models\WholesaleOffer::STATUS_ACTIVE)->count() === 0)
                    <p class="font-medium">{{ trans('jemlalens::app.search.empty_catalog') }}</p>
                    <p class="mt-1">{{ trans('jemlalens::app.search.empty_catalog_hint') }}</p>
                @else
                    <p class="font-medium">{{ trans('jemlalens::app.search.no_results') }}</p>
                    <p class="mt-1">{{ trans('jemlalens::app.search.no_results_hint') }}</p>
                @endif
            </div>
        @else
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($results as $row)
                    @include('jemlalens::shop.jemlalens.partials.offer-card', ['offer' => $row['offer'], 'score' => $row['score']])
                @endforeach
            </div>
        @endif

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('shop.jemlalens.search.show') }}" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                {{ trans('jemlalens::app.search.title') }}
            </a>
            <a href="{{ route('shop.jemlalens.offers.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                {{ trans('jemlalens::app.search.browse_catalog') }}
            </a>
        </div>
    </div>
</x-shop::layouts>
