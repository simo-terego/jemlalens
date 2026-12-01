<x-shop::layouts>
    <x-slot:title>
        {{ trans('marketplace::customer.dashboard_index.my_marketplace') }}
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <h1 class="text-2xl font-bold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.my_marketplace') }}</h1>
        <p class="mt-1 text-sm text-zinc-500">{{ trans('marketplace::customer.dashboard_index.wishlist_followed_shops_recently') }}</p>

        @if (session('success'))
            <div class="mt-6 rounded-md bg-emerald-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::customer.dashboard_index.loyalty_points') }}</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $loyaltyBalance }}</p>
                <a href="{{ route('shop.marketplace.customer.loyalty.index') }}" class="mt-1 inline-block text-xs text-blue-600 hover:underline">{{ trans('marketplace::customer.dashboard_index.view_points') }}</a>
            </div>
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::customer.dashboard_index.wishlist_items') }}</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $wishlistItems->count() }}</p>
                <a href="{{ route('shop.customers.account.wishlist.index') }}" class="mt-1 inline-block text-xs text-blue-600 hover:underline">{{ trans('marketplace::customer.dashboard_index.view_wishlist') }}</a>
            </div>
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::customer.dashboard_index.shops_followed') }}</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $follows->count() }}</p>
                <a href="{{ route('shop.marketplace.customer.follows.index') }}" class="mt-1 inline-block text-xs text-blue-600 hover:underline">{{ trans('marketplace::customer.dashboard_index.view_following') }}</a>
            </div>
            <div class="rounded-lg border border-zinc-200 bg-white p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ trans('marketplace::customer.dashboard_index.saved_addresses') }}</p>
                <p class="mt-1 text-2xl font-bold text-zinc-800">{{ $addresses->count() }}</p>
                <a href="{{ route('shop.customers.account.addresses.index') }}" class="mt-1 inline-block text-xs text-blue-600 hover:underline">{{ trans('marketplace::customer.dashboard_index.manage_addresses') }}</a>
            </div>
        </div>

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.last_orders') }}</h2>
        @if ($recentOrders->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::customer.dashboard_index.no_orders_yet') }}</p>
        @else
            <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">{{ trans('marketplace::customer.dashboard_index.order') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::customer.dashboard_index.date') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::customer.dashboard_index.status') }}</th>
                            <th class="px-4 py-3">{{ trans('marketplace::customer.dashboard_index.total') }}</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 bg-white">
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td class="px-4 py-3 font-medium">#{{ $order->increment_id }}</td>
                                <td class="px-4 py-3 text-zinc-600">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $order->status }}</td>
                                <td class="px-4 py-3">{{ core()->formatBasePrice($order->grand_total) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('shop.customers.account.orders.view', $order->id) }}" class="font-medium text-blue-600 hover:underline">{{ trans('marketplace::customer.dashboard_index.view') }}</a>
                                    <span class="mx-1 text-zinc-300">|</span>
                                    <a href="{{ route('shop.customers.account.orders.reorder', $order->id) }}" class="font-medium text-blue-600 hover:underline">{{ trans('marketplace::customer.dashboard_index.reorder') }}</a>
                                    @if (\Simo\Marketplace\Models\ReturnRequest::allowedType($order))
                                        <span class="mx-1 text-zinc-300">|</span>
                                        <a href="{{ route('shop.marketplace.customer.returns.create', $order->id) }}" class="font-medium text-blue-600 hover:underline">{{ \Simo\Marketplace\Models\ReturnRequest::allowedType($order) === 'cancel' ? 'Cancel' : 'Return' }}</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <a href="{{ route('shop.customers.account.orders.index') }}" class="mt-3 inline-block text-sm text-blue-600 hover:underline">{{ trans('marketplace::customer.dashboard_index.all_orders') }}</a>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.top_ordered_products') }}</h2>
        @if ($topOrdered->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::customer.dashboard_index.products_you_order_will') }}</p>
        @else
            <div class="mt-3 grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($topOrdered as $row)
                    @php $flat = $topProducts->get($row->product_id); @endphp
                    @if ($flat)
                        <a href="{{ route('shop.product_or_category.index', $flat->url_key) }}" class="group overflow-hidden rounded-lg border border-zinc-200 bg-white hover:shadow-md">
                            @if ($flat->base_image)
                                <img src="{{ Storage::url($flat->base_image) }}" alt="{{ $flat->name }}" loading="lazy" class="h-40 w-full object-cover"> @endif
                            <div class="p-3">
                                <p class="text-sm font-semibold text-zinc-800 group-hover:text-blue-600">{{ $flat->name }}</p>
                                <p class="mt-1 text-sm font-bold">{{ core()->formatPrice($flat->special_price ?: $flat->price) }}</p>
                                <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::customer.dashboard_index.ordered_value_time_s', ['value' => (int) $row->total_qty]) }}</p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.cancel_return_requests') }}</h2>
        @if ($returnRequests->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::customer.dashboard_index.no_requests_yet_you') }}</p>
        @else
            <div class="mt-3 space-y-3">
                @foreach ($returnRequests as $request)
                    <div class="rounded-lg border border-zinc-200 bg-white p-4 text-sm">
                        <p class="font-semibold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.type_order_order', ['type' => $request->type === 'cancel' ? 'Cancellation' : 'Return', 'order' => $request->order?->increment_id ?? $request->order_id]) }}</p>
                        <p class="mt-1 text-zinc-700">{{ $request->reason }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $request->created_at->format('d M Y H:i') }} · {{ ucfirst($request->status) }}{{ $request->admin_note ? ' — '.$request->admin_note : '' }}</p>
                    </div>
                @endforeach
            </div>
        @endif
        <a href="{{ route('shop.marketplace.customer.returns.index') }}" class="mt-3 inline-block text-sm text-blue-600 hover:underline">{{ trans('marketplace::customer.dashboard_index.all_requests') }}</a>

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.wishlist') }}</h2>
        @if ($wishlistItems->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::customer.dashboard_index.your_wishlist_is_empty') }}</p>
        @else
            <div class="mt-3 grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($wishlistItems as $item)
                    @php $flat = $wishlistProducts->get($item->product_id); @endphp
                    @if ($flat)
                        <a href="{{ route('shop.product_or_category.index', $flat->url_key) }}" class="group overflow-hidden rounded-lg border border-zinc-200 bg-white hover:shadow-md">
                            @if ($flat->base_image)
                                <img src="{{ Storage::url($flat->base_image) }}" alt="{{ $flat->name }}" loading="lazy" class="h-40 w-full object-cover"> @endif
                            <div class="p-3">
                                <p class="text-sm font-semibold text-zinc-800 group-hover:text-blue-600">{{ $flat->name }}</p>
                                <p class="mt-1 text-sm font-bold">{{ core()->formatPrice($flat->special_price ?: $flat->price) }}</p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
            <a href="{{ route('shop.customers.account.wishlist.index') }}" class="mt-3 inline-block text-sm text-blue-600 hover:underline">{{ trans('marketplace::customer.dashboard_index.open_wishlist_to_move') }}</a>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.shops_you_follow') }}</h2>
        @if ($follows->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::customer.dashboard_index.you_are_not_following') }}</p>
        @else
            <div class="mt-3 grid gap-3 md:grid-cols-2">
                @foreach ($follows as $follow)
                    <a href="{{ route('shop.marketplace.seller.shop', $follow->seller->slug) }}" class="rounded-lg border border-zinc-200 bg-white p-4 hover:shadow-md">
                        <p class="text-sm font-semibold text-zinc-800">{{ $follow->seller->shop_name }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $follow->seller->description ? mb_substr($follow->seller->description, 0, 100) : '' }}</p>
                    </a>
                @endforeach
            </div>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.recently_viewed') }}</h2>
        @if ($recentlyViewed->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::customer.dashboard_index.products_you_view_will') }}</p>
        @else
            <div class="mt-3 grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($recentlyViewed as $viewed)
                    @php $flat = $recentProducts->get($viewed->product_id); @endphp
                    @if ($flat)
                        <a href="{{ route('shop.product_or_category.index', $flat->url_key) }}" class="group overflow-hidden rounded-lg border border-zinc-200 bg-white hover:shadow-md">
                            @if ($flat->base_image)
                                <img src="{{ Storage::url($flat->base_image) }}" alt="{{ $flat->name }}" loading="lazy" class="h-40 w-full object-cover"> @endif
                            <div class="p-3">
                                <p class="text-sm font-semibold text-zinc-800 group-hover:text-blue-600">{{ $flat->name }}</p>
                                <p class="mt-1 text-sm font-bold">{{ core()->formatPrice($flat->special_price ?: $flat->price) }}</p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.review_your_purchases') }}</h2>
        @if ($reviewable->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::customer.dashboard_index.no_purchases_waiting_for') }}</p>
        @else
            <div class="mt-3 space-y-4">
                @foreach ($reviewable as $row)
                    <form method="POST" action="{{ route('shop.marketplace.customer.reviews.store') }}" class="rounded-lg border border-zinc-200 bg-white p-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $row->product_id }}">
                        <p class="text-sm font-semibold text-zinc-800">{{ $row->name }}</p>
                        <div class="mt-2 grid gap-3 md:grid-cols-3">
                            <div>
                                <label class="block text-xs font-medium text-zinc-600">{{ trans('marketplace::customer.dashboard_index.rating_1_5') }}</label>
                                <select name="rating" required class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                                    <option value="5">{{ trans('marketplace::customer.dashboard_index.5_excellent') }}</option>
                                    <option value="4">{{ trans('marketplace::customer.dashboard_index.4_good') }}</option>
                                    <option value="3">{{ trans('marketplace::customer.dashboard_index.3_ok') }}</option>
                                    <option value="2">{{ trans('marketplace::customer.dashboard_index.2_poor') }}</option>
                                    <option value="1">{{ trans('marketplace::customer.dashboard_index.1_bad') }}</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-medium text-zinc-600">{{ trans('marketplace::customer.dashboard_index.title') }}</label>
                                <input type="text" name="title" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="block text-xs font-medium text-zinc-600">{{ trans('marketplace::customer.dashboard_index.your_review') }}</label>
                            <textarea name="comment" rows="2" required class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2 text-sm"></textarea>
                        </div>
                        <button type="submit" class="mt-3 rounded-md bg-blue-500 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::customer.dashboard_index.publish_review') }}</button>
                    </form>
                @endforeach
            </div>
        @endif

        @if ($myReviews->isNotEmpty())
            <h2 class="mt-10 text-lg font-semibold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.your_reviews') }}</h2>
            <div class="mt-3 space-y-3">
                @foreach ($myReviews as $review)
                    <div class="rounded-lg border border-zinc-200 bg-white p-4">
                        <p class="text-sm"><span class="text-amber-500">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}</span> <span class="font-semibold">{{ $review->product->name ?? '' }}</span></p>
                        <p class="mt-1 text-sm text-zinc-700">{{ $review->comment }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $review->created_at->format('Y-m-d') }} · {{ $review->status }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        <h2 class="mt-10 text-lg font-semibold text-zinc-800">{{ trans('marketplace::customer.dashboard_index.saved_addresses') }}</h2>
        @if ($addresses->isEmpty())
            <p class="mt-2 text-sm text-zinc-600">{{ trans('marketplace::customer.dashboard_index.no_saved_addresses_yet') }}</p>
        @else
            <div class="mt-3 grid gap-3 md:grid-cols-2">
                @foreach ($addresses as $address)
                    <div class="rounded-lg border border-zinc-200 bg-white p-4 text-sm text-zinc-700">
                        <p class="font-semibold">{{ $address->first_name }} {{ $address->last_name }}</p>
                        <p>{{ $address->address1 }}, {{ $address->city }} {{ $address->postcode }}</p>
                        <p class="text-xs text-zinc-500">{{ $address->phone }}</p>
                    </div>
                @endforeach
            </div>
        @endif
        <a href="{{ route('shop.customers.account.addresses.index') }}" class="mt-3 inline-block text-sm text-blue-600 hover:underline">{{ trans('marketplace::customer.dashboard_index.manage_addresses') }}</a>
    </div>
</x-shop::layouts>
