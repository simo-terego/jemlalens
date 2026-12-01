<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::seller.products_index.import_products') }}
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::seller.products_index.import_products') }}</h1>

        <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.import_index.paste_the_url_of') }}</p>

        <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.import_index.up_to_maxproducts_products', ['maxProducts' => $maxProducts]) }}</p>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('shop.marketplace.seller.import.fetch') }}" class="mt-6 grid gap-4">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.import_index.store_url') }}</label>
                <input type="url" name="store_url" value="{{ old('store_url') }}" placeholder="https://example.com" required
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::seller.import_index.example_https_example_com') }}</p>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="rounded-md bg-blue-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::seller.import_index.fetch_products') }}</button>
                <a href="{{ route('shop.marketplace.seller.products.index') }}" class="rounded-md border border-zinc-300 px-6 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.import_index.back_to_my_products') }}</a>
            </div>
        </form>
    </div>
</x-shop::layouts>
