<x-shop::layouts>
    <x-slot:title>
        {{ trans('jemlalens::app.search.title') }} — JemlaLens
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('jemlalens::app.search.title') }}</h1>
        <p class="mt-2 text-sm text-zinc-600">{{ trans('jemlalens::app.search.subtitle') }}</p>

        <form
            method="POST"
            action="{{ route('shop.jemlalens.search.run') }}"
            enctype="multipart/form-data"
            class="mt-6 space-y-5 rounded-lg border border-zinc-200 bg-white p-6 shadow-sm"
        >
            @csrf

            <div>
                <label for="image" class="block text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.search.upload_label') }}</label>
                <input
                    type="file"
                    name="image"
                    id="image"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm"
                >
                <p class="mt-1 text-xs text-zinc-500">{{ trans('jemlalens::app.search.upload_hint') }}</p>
            </div>

            <div>
                <label for="q" class="block text-sm font-medium text-zinc-700">{{ trans('jemlalens::app.search.text_label') }}</label>
                <input
                    type="text"
                    name="q"
                    id="q"
                    value="{{ old('q') }}"
                    placeholder="{{ trans('jemlalens::app.search.text_placeholder') }}"
                    class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm"
                >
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

            <button type="submit" class="w-full rounded-md bg-emerald-600 px-4 py-3 text-sm font-medium text-white hover:bg-emerald-700">
                {{ trans('jemlalens::app.search.submit') }}
            </button>
        </form>
    </div>
</x-shop::layouts>
