<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::seller.products_index.my_products') }}
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::seller.products_index.my_products_2') }}</h1>

            <a href="{{ route('shop.marketplace.seller.products.create') }}"
                class="rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                {{ trans('marketplace::seller.products_index.add_product') }}
            </a>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        <div class="mt-6 flex gap-2 text-sm">
            <a href="{{ route('shop.marketplace.seller.dashboard') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.dashboard') }}</a>
            <a href="{{ route('shop.marketplace.seller.products.index') }}" class="rounded-md bg-blue-500 px-4 py-2 font-medium text-white">{{ trans('marketplace::seller.products_index.my_products_2') }}</a>
            <a href="{{ route('shop.marketplace.seller.orders.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.my_orders') }}</a>
            <a href="{{ route('shop.marketplace.seller.payouts.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.payouts') }}</a>
            <a href="{{ route('shop.marketplace.seller.import.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::seller.products_index.import_products') }}</a>
        </div>

        @if ($products->isEmpty())
            <p class="mt-6 text-sm text-zinc-600">{{ trans('marketplace::seller.products_index.you_have_no_products') }}</p>
        @else
            <div class="mt-6 overflow-x-auto rounded-lg border border-zinc-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.products_index.product') }}</th>
                            <th class="px-4 py-3">SKU</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.products_index.price') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::seller.products_index.status') }}</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white">
                        @foreach ($products as $product)
                            @php $flat = $flatByProduct->get($product->id); @endphp
                            <tr>
                                <td class="px-4 py-3 font-medium text-zinc-800">{{ $flat?->name ?? $product->sku }}</td>
                                <td class="px-4 py-3 text-zinc-600">{{ $product->sku }}</td>
                                <td class="px-4 py-3">{{ $flat ? core()->formatPrice($flat->price) : '-' }}</td>
                                <td class="px-4 py-3">
                                    @if ($flat && $flat->status)
                                        <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ trans('marketplace::seller.products_index.approved') }}</span>
                                    @else
                                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">{{ trans('marketplace::seller.products_index.pending_approval') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('shop.marketplace.seller.products.edit', $product->id) }}" class="font-medium text-blue-600 hover:underline">{{ trans('marketplace::seller.products_index.edit') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-shop::layouts>
