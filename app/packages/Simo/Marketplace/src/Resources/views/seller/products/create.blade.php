<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::seller.products_create.add_product') }}
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::seller.products_create.add_a_product') }}</h1>

        <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::seller.products_create.your_product_will_be') }}</p>

        @if ($errors->any())
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('shop.marketplace.seller.products.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-4">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.products_create.product_name') }}</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.products_create.sku') }}</label>
                <input type="text" name="sku" value="{{ old('sku') }}" required
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::seller.products_create.letters_numbers_dashes_and') }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.products_create.price_mad') }}</label>
                    <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.products_create.stock_quantity') }}</label>
                    <input type="number" min="0" name="quantity" value="{{ old('quantity', 10) }}" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.products_create.category') }}</label>
                    <select name="category_id" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                        <option value="">{{ trans('marketplace::seller.products_create.select_a_category') }}</option>
                        @foreach ($categories as $id => $name)
                            <option value="{{ $id }}" @selected(old('category_id') == $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.products_create.weight_kg') }}</label>
                    <input type="number" step="0.01" min="0" name="weight" value="{{ old('weight', 1) }}"
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::products.type') }} *</label>
                <select name="type" required
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    <option value="simple" @selected(old('type', 'simple') === 'simple')>{{ trans('marketplace::products.type_simple') }}</option>
                    <option value="booking" @selected(old('type') === 'booking')>{{ trans('marketplace::products.type_booking') }}</option>
                </select>
                <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::products.type_booking_hint') }}</p>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.products_create.short_description') }}</label>
                <textarea name="short_description" rows="2"
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">{{ old('short_description') }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.products_create.description') }}</label>
                <textarea name="description" rows="4"
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::seller.products_create.product_images') }}</label>
                <input type="file" name="images[]" multiple accept="image/*"
                    class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::seller.products_create.up_to_5_images') }}</p>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="rounded-md bg-blue-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    {{ trans('marketplace::seller.products_create.create_product') }}
                </button>

                <a href="{{ route('shop.marketplace.seller.products.index') }}"
                    class="rounded-md border border-zinc-300 px-6 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50">
                    {{ trans('marketplace::seller.coupons_form.cancel') }}
                </a>
            </div>
        </form>
    </div>
</x-shop::layouts>
