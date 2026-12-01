<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::promotions.index.title') }}
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::promotions.index.title') }}</p>

        <form method="GET" action="{{ route('admin.marketplace.promotions.index') }}" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ trans('marketplace::promotions.index.search_placeholder') }}"
                class="rounded-md border border-zinc-300 px-3 py-2 text-sm">
            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                {{ trans('marketplace::promotions.index.search') }}
            </button>
        </form>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if ($products->isEmpty())
        <p class="mt-6 text-sm text-gray-600">{{ trans('marketplace::promotions.index.no_products') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-zinc-200">
            <table class="w-full bg-white text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::promotions.index.product') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::promotions.index.sku') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::promotions.index.flags') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @foreach ($products as $product)
                        @php $row = $settings[$product->id] ?? null; @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                            <td class="px-4 py-3">{{ $product->sku }}</td>
                            <td class="px-4 py-3">
                                <span class="flex flex-wrap gap-1">
                                    @if ($row?->eligible_as_gift)
                                        <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700">{{ trans('marketplace::promotions.index.gift') }}</span>
                                    @endif
                                    @if ($row?->show_fbt)
                                        <span class="rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">{{ trans('marketplace::promotions.index.fbt') }}</span>
                                    @endif
                                    @if ($row?->in_daily_deal)
                                        <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700">{{ trans('marketplace::promotions.index.deal') }}</span>
                                    @endif
                                    @if ($row?->buy_two_enabled)
                                        <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">{{ trans('marketplace::promotions.index.buy_two') }}</span>
                                    @endif
                                    @if ($row?->low_stock_badge)
                                        <span class="rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-700">{{ trans('marketplace::promotions.index.low_stock') }}</span>
                                    @endif
                                    @if (! $row || (! $row->eligible_as_gift && ! $row->show_fbt && ! $row->in_daily_deal && ! $row->buy_two_enabled && ! $row->low_stock_badge))
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.marketplace.promotions.edit', $product->id) }}"
                                    class="rounded-md border border-zinc-300 px-3 py-1.5 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">
                                    {{ trans('marketplace::promotions.index.edit') }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @endif
</x-admin::layouts>
