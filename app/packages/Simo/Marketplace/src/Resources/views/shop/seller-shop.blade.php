<x-shop::layouts>
    <x-slot:title>
        {{ $seller->shop_name }}
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-10">
        @if (session('success'))
            <div class="mb-6 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        @if ($seller->banner_path)
            <img src="{{ Storage::url($seller->banner_path) }}" alt="{{ $seller->shop_name }} banner" loading="lazy" class="h-48 w-full rounded-lg object-cover"> @endif

        <div class="border-b border-zinc-200 pb-6 {{ $seller->banner_path ? 'pt-6' : '' }}">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-start gap-4">
                    @if ($seller->logo_path)
                        <img src="{{ Storage::url($seller->logo_path) }}" alt="{{ $seller->shop_name }} logo" loading="lazy" class="h-16 w-16 rounded-lg object-cover"> @endif
                    <div>
                        <h1 class="text-3xl font-bold text-zinc-800">
                            {{ $seller->shop_name }} @if ($seller->is_verified)
                                <span class="ml-1 inline-block rounded-full bg-green-100 px-2 py-0.5 align-middle text-sm font-semibold text-green-800">{{ trans('marketplace::sellers.verified') }}</span>
                            @endif
                        </h1>
                        @if ($averageRating)
                            <p class="mt-1 text-sm text-amber-500">{{ str_repeat('★', (int) round($averageRating)) }} <span class="text-zinc-600">{{ trans('marketplace::shop.seller_shop.averagerating_5_from_count', ['averageRating' => $averageRating, 'count' => $reviews->count()]) }}</span></p>
                        @endif
                        <p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::shop.seller_shop.followerscount_follower_s', ['followersCount' => $followersCount]) }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('shop.marketplace.customer.follows.toggle', $seller->id) }}">
                    @csrf
                    <button type="submit" class="rounded-md {{ $isFollowing ? 'border border-zinc-300 text-zinc-700 hover:bg-zinc-50' : 'bg-blue-500 text-white hover:bg-blue-700' }} px-4 py-2 text-sm font-semibold">
                        {{ $isFollowing ? trans('marketplace::shop.seller_shop.following') : trans('marketplace::shop.seller_shop.follow_this_shop') }}
                    </button>
                </form>
            </div>

            @if ($seller->description)
                <p class="mt-2 max-w-2xl text-sm text-zinc-600">{{ $seller->description }}</p>
            @endif

            <div class="mt-3 flex gap-4 text-sm">
                @if ($seller->facebook_url)
                    <a href="{{ $seller->facebook_url }}" target="_blank" rel="noopener" class="text-blue-600 hover:underline">{{ trans('marketplace::shop.seller_shop.facebook') }}</a>
                @endif
                @if ($seller->instagram_url)
                    <a href="{{ $seller->instagram_url }}" target="_blank" rel="noopener" class="text-blue-600 hover:underline">{{ trans('marketplace::shop.seller_shop.instagram') }}</a>
                @endif
                @if ($seller->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $seller->whatsapp) }}" target="_blank" rel="noopener" class="text-green-600 hover:underline">{{ trans('marketplace::shop.seller_shop.whatsapp') }}</a>
                @endif
            </div>

            <p class="mt-2 text-xs text-zinc-500">{{ trans('marketplace::shop.seller_shop.cash_on_delivery_available') }}</p>
        </div>

        @if ($products->isEmpty())
            <p class="mt-8 text-sm text-zinc-600">{{ trans('marketplace::shop.seller_shop.this_seller_has_no') }}</p>
        @else
            <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($products as $product)
                    <a href="{{ route('shop.product_or_category.index', $product->url_key) }}"
                        class="group overflow-hidden rounded-lg border border-zinc-200 bg-white transition hover:shadow-md">
                        @if ($product->base_image)
                            @php $imageUrls = image_urls($product->base_image); @endphp
                            <img src="{{ $imageUrls['medium_image_url'] }}"
                                srcset="{{ $imageUrls['small_image_url'] }} 150w, {{ $imageUrls['medium_image_url'] }} 300w"
                                sizes="(max-width: 768px) 150px, (max-width: 1200px) 300px, 600px"
                                alt="{{ $product->name }}" loading="lazy" class="h-48 w-full object-cover">
                        @else
                            <div class="flex h-48 items-center justify-center bg-zinc-100 text-4xl text-zinc-300">
                                {{ mb_substr($product->name, 0, 1) }}
                            </div>
                        @endif

                        <div class="p-4">
                            <p class="text-sm font-semibold text-zinc-800 group-hover:text-blue-600">{{ $product->name }}</p>

                            <p class="mt-1 text-sm font-bold text-zinc-900">
                                {{ core()->formatPrice($product->price) }}
                            </p>

                            @if ($product->special_price)
                                <p class="text-xs text-zinc-500">
                                    <span class="line-through">{{ core()->formatPrice($product->price) }}</span>
                                    <span class="font-semibold text-red-600">{{ core()->formatPrice($product->special_price) }}</span>
                                </p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        @if ($reviews->isNotEmpty())
            <h2 class="mt-10 text-lg font-semibold text-zinc-800">{{ trans('marketplace::shop.seller_shop.customer_reviews') }}</h2>
            <div class="mt-3 space-y-3">
                @foreach ($reviews as $review)
                    <div class="rounded-lg border border-zinc-200 bg-white p-4">
                        <p class="text-sm"><span class="text-amber-500">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}</span> <span class="font-semibold">{{ $review->product->name ?? '' }}</span></p>
                        <p class="mt-1 text-sm text-zinc-700">{{ $review->comment }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $review->customer->first_name ?? $review->name }} · {{ $review->created_at->format('Y-m-d') }}</p>
                        @if ($replies->has($review->id))
                            <p class="mt-2 rounded-md bg-blue-50 p-3 text-sm text-blue-800"><span class="font-semibold">{{ trans('marketplace::shop.seller_shop.seller_reply') }}</span> {{ $replies->get($review->id)->reply }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-10 max-w-2xl rounded-lg border border-zinc-200 bg-white p-6">
            <h2 class="text-lg font-semibold text-zinc-800">{{ trans('marketplace::sellers.report_title') }}</h2>

            @if ($errors->any())
                <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('shop.marketplace.seller.report', $seller->slug) }}" class="mt-4 grid gap-4">
                @csrf

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::sellers.report_reason') }} *</label>
                    <select name="reason" required
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                        @foreach (['spam', 'fake_products', 'fraud', 'inappropriate', 'other'] as $reason)
                            <option value="{{ $reason }}" @selected(old('reason') === $reason)>{{ trans('marketplace::sellers.report_reason_'.$reason) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::sellers.report_message') }}</label>
                    <textarea name="message" rows="3"
                        class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">{{ old('message') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::sellers.report_name') }}</label>
                        <input type="text" name="reporter_name" value="{{ old('reporter_name') }}"
                            class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-zinc-700">{{ trans('marketplace::sellers.report_email') }}</label>
                        <input type="email" name="reporter_email" value="{{ old('reporter_email') }}"
                            class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <button type="submit" class="rounded-md bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        {{ trans('marketplace::sellers.report_submit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-shop::layouts>
