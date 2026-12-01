<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::seller.products_index.import_products') }}
    </x-slot>

    <div class="mx-auto max-w-4xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::seller.products_index.import_products') }}</h1>

        <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.import_preview.found_value_products_on', ['value' => count($products), 'platform' => $platform === 'woocommerce' ? 'WooCommerce' : 'Shopify']) }} <span class="font-medium">{{ $storeUrl }}</span>{{ trans('marketplace::seller.import_preview.tick_the_ones_to') }}</p>

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('shop.marketplace.seller.import.run') }}" class="mt-6">
            @csrf

            <div class="max-w-md">
                <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.import_preview.category_for_imported_products') }}</label>
                <select name="category_id"
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    <option value="">{{ trans('marketplace::seller.import_preview.imported_a_new_category') }}</option>
                    @foreach ($categories as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-6 divide-y divide-zinc-100 overflow-hidden rounded-lg border border-zinc-200 bg-white">
                @foreach ($products as $index => $product)
                    <label class="flex cursor-pointer items-center gap-4 px-4 py-3 hover:bg-zinc-50">
                        <input type="checkbox" name="selected[]" value="{{ $index }}" checked class="h-4 w-4">

                        @if (! empty($product['images'][0]))
                            <img src="{{ $product['images'][0] }}" alt="" class="h-16 w-16 rounded-md border border-zinc-200 object-cover">
                        @else
                            <div class="flex h-16 w-16 items-center justify-center rounded-md bg-zinc-100 text-xl text-zinc-400">{{ mb_substr($product['name'], 0, 1) }}</div>
                        @endif

                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-medium text-zinc-800">{{ $product['name'] }}</span>
                            <span class="mt-0.5 block truncate text-xs text-zinc-500">{{ $product['short_description'] }}</span>
                            @if ($product['category'])
                                <span class="mt-0.5 block text-xs text-zinc-400">{{ $product['category'] }}</span>
                            @endif
                        </span>

                        <span class="text-right text-sm">
                            <span class="block font-bold text-zinc-900">{{ core()->formatPrice($product['price']) }}</span>
                            @if ($product['special_price'])
                                <span class="block text-xs text-red-600">{{ trans('marketplace::seller.import_preview.sale_value', ['value' => core()->formatPrice($product['special_price'])]) }}</span>
                            @endif
                        </span>
                    </label>
                @endforeach
            </div>

            <div class="mt-6 flex gap-2">
                <button type="submit" class="rounded-md bg-blue-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::seller.import_preview.import_selected_products') }}</button>
                <a href="{{ route('shop.marketplace.seller.import.index') }}" class="rounded-md border border-zinc-300 px-6 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.import_preview.back') }}</a>
            </div>
        </form>
    </div>
</x-shop::layouts>
