@php
    use Simo\Marketplace\Models\HomepageSection;
@endphp

<div class="mx-auto max-w-6xl px-4">
    @foreach ($sections as $entry)
        @php
            $section = $entry['section'];
            $data = $entry['data'];
            $title = $section->setting('title');
            $subtitle = $section->setting('subtitle');
        @endphp

        <section class="{{ $section->type === HomepageSection::TYPE_NOTIFICATION_BAR ? 'py-2' : 'py-8' }}" data-marketplace-section="{{ $section->type }}"> @if ($title && ! in_array($section->type, [HomepageSection::TYPE_STATIC_CONTENT, HomepageSection::TYPE_SERVICES_CONTENT, HomepageSection::TYPE_FOOTER_LINKS, HomepageSection::TYPE_NOTIFICATION_BAR]))
                <div class="mb-4 flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-zinc-800">{{ $title }}</h2>
                        @if ($subtitle)
                            <p class="mt-1 text-sm text-zinc-500">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>
            @endif

            @switch ($section->type)
                @case (HomepageSection::TYPE_IMAGE_SLIDER)
                @case (HomepageSection::TYPE_BANNERS_CAROUSEL)
                    @php
                        $slides = [];
                        for ($i = 1; $i <= 3; $i++) {
                            if ($section->setting("slide{$i}_image") || $section->setting("slide{$i}_title")) {
                                $slides[] = [
                                    'image' => $section->setting("slide{$i}_image"),
                                    'title' => $section->setting("slide{$i}_title"),
                                    'link' => $section->setting("slide{$i}_link"),
                                ];
                            }
                        }
                        if (empty($slides) && $section->setting('image_url')) {
                            $slides[] = ['image' => $section->setting('image_url'), 'title' => $title, 'link' => $section->setting('link_url')];
                        }
                    @endphp

                    @if ($slides)
                        <div class="mp-carousel flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2" data-mp-carousel>
                            @foreach ($slides as $slide)
                                <div class="w-full min-w-full snap-center overflow-hidden rounded-lg">
                                    @if ($slide['link'])
                                        <a href="{{ $slide['link'] }}" class="block">
                                    @endif
                                    @if ($slide['image'])
                                        <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] ?? $section->name }}" loading="lazy" class="h-64 w-full object-cover md:h-80">
                                    @else
                                        <div class="flex h-64 items-center justify-center bg-gradient-to-r from-blue-600 to-teal-500 text-2xl font-bold text-white md:h-80">{{ $slide['title'] ?? $section->name }}</div>
                                    @endif
                                    @if ($slide['title'] && $slide['image'])
                                        <p class="bg-black px-4 py-3 text-sm font-semibold text-white">{{ $slide['title'] }}</p>
                                    @endif
                                    @if ($slide['link'])
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-2 flex gap-2">
                            <button type="button" data-mp-prev class="rounded-md border border-zinc-300 px-3 py-1 text-sm text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::shop.home_sections.prev') }}</button>
                            <button type="button" data-mp-next class="rounded-md border border-zinc-300 px-3 py-1 text-sm text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::shop.home_sections.next') }}</button>
                        </div>
                    @endif
                    @break

                @case (HomepageSection::TYPE_NOTIFICATION_BAR)
                    @php
                        $barText = $section->setting('text') ?: $section->setting('title');
                        $barLink = $section->setting('link_url');
                    @endphp
                    @if ($barText)
                        <div class="mp-notification-bar flex items-center justify-center gap-3 rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white" role="status">
                            @if ($barLink)
                                <a href="{{ $barLink }}" class="hover:underline">{{ $barText }}</a>
                            @else
                                <span>{{ $barText }}</span>
                            @endif
                            <button type="button" data-mp-dismiss aria-label="{{ trans('marketplace::shop.home_sections.dismiss_announcement') }}" class="shrink-0 rounded px-1 text-lg leading-none hover:bg-amber-600">{{ trans('marketplace::shop.home_sections.text') }}</button>
                        </div>
                    @endif
                    @break

                @case (HomepageSection::TYPE_PRODUCT_GRID)
                    @php $grid = $data['grid']; @endphp
                    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4" data-mp-grid>
                        @foreach ($grid['products'] as $product)
                            @include('marketplace::shop.home.partials.product-card', ['product' => $product])
                        @endforeach
                    </div>
                    @if ($grid['products']->isEmpty())
                        <p class="text-sm text-zinc-500">{{ trans('marketplace::shop.home_sections.no_products_match_this') }}</p>
                    @endif
                    @if ($grid['has_more'] && $section->setting('show_more', '1') !== '0')
                        <div class="mt-6 text-center">
                            <button type="button" data-mp-load-more data-page="2" data-section="{{ $section->id }}" data-per-page="{{ $grid['per_page'] }}" class="rounded-md border border-zinc-300 px-6 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::shop.home_sections.show_more') }}</button>
                        </div>
                    @endif
                    @break

                @case (HomepageSection::TYPE_TOP_STORES)
                    @if ($data['sellers']->isNotEmpty())
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                            @foreach ($data['sellers'] as $seller)
                                @include('marketplace::shop.partials.store-card', [
                                    'seller' => $seller,
                                    'productsCount' => $seller->products_count,
                                    'compact' => true,
                                ])
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-zinc-500">{{ trans('marketplace::shop.home_sections.no_featured_stores_yet') }}</p>
                    @endif
                    @break

                @case (HomepageSection::TYPE_BEST_SELLERS)
                    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                        @foreach ($data['products'] as $product)
                            @include('marketplace::shop.home.partials.product-card', ['product' => $product])
                        @endforeach
                    </div>
                    @if ($data['products']->isEmpty())
                        <p class="text-sm text-zinc-500">{{ trans('marketplace::shop.home_sections.no_best_sellers_yet') }}</p>
                    @endif
                    @break

                @case (HomepageSection::TYPE_COUNTDOWN_DEAL)
                    @php $deal = $data['product'] ?? null; @endphp
                    @if ($deal)
                        <div class="flex flex-col gap-6 rounded-lg border border-red-200 bg-red-50 p-6 md:flex-row md:items-center">
                            <div class="md:w-1/2">
                                <p class="text-xs font-bold uppercase tracking-wide text-red-600">{{ trans('marketplace::shop.home_sections.today_s_deal_ends') }}</p>
                                <p class="mt-1 text-3xl font-bold tabular-nums text-zinc-900" data-mp-countdown="{{ $section->setting('ends_at') }}">--:--:--</p>
                                <h3 class="mt-3 text-lg font-semibold text-zinc-800">{{ $deal->name }}</h3>
                                <p class="mt-1 text-xl font-bold text-red-600">{{ core()->formatPrice($deal->special_price ?: $deal->price) }}</p>
                                @if ($deal->special_price)
                                    <p class="text-sm text-zinc-500"><span class="line-through">{{ core()->formatPrice($deal->price) }}</span></p>
                                @endif
                                <a href="{{ route('shop.product_or_category.index', $deal->url_key) }}" class="mt-4 inline-block rounded-md bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-700">{{ trans('marketplace::shop.home_sections.shop_the_deal') }}</a>
                            </div>
                            <div class="md:w-1/2">
                                @if ($deal->base_image)
                                    <img src="{{ Storage::url($deal->base_image) }}" alt="{{ $deal->name }}" loading="lazy" class="h-64 w-full rounded-lg object-cover"> @endif
                            </div>
                        </div>
                    @endif
                    @break

                @case (HomepageSection::TYPE_SHOP_BY_CATEGORY)
                @case (HomepageSection::TYPE_CATEGORY_CAROUSEL)
                    <div class="mp-carousel flex gap-4 overflow-x-auto pb-2" data-mp-carousel>
                        @foreach ($data['categories'] as $category)
                            <a href="{{ route('shop.product_or_category.index', $category->slug) }}" class="w-40 shrink-0 overflow-hidden rounded-lg border border-zinc-200 bg-white text-center hover:shadow-md">
                                @if ($category->image)
                                    <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" loading="lazy" class="h-32 w-full object-cover"> @else
                                    <div class="flex h-32 items-center justify-center bg-zinc-100 text-3xl text-zinc-300">{{ mb_substr($category->name, 0, 1) }}</div>
                                @endif
                                <p class="px-2 py-3 text-sm font-semibold text-zinc-800">{{ $category->name }}</p>
                            </a>
                        @endforeach
                    </div>
                    <div class="mt-2 flex gap-2">
                        <button type="button" data-mp-prev class="rounded-md border border-zinc-300 px-3 py-1 text-sm text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::shop.home_sections.prev') }}</button>
                        <button type="button" data-mp-next class="rounded-md border border-zinc-300 px-3 py-1 text-sm text-zinc-700 hover:bg-zinc-50">{{ trans('marketplace::shop.home_sections.next') }}</button>
                    </div>
                    @break

                @case (HomepageSection::TYPE_CUSTOMER_REVIEWS)
                    @if ($data['reviews']->isNotEmpty())
                        <div class="grid gap-4 md:grid-cols-3">
                            @foreach ($data['reviews'] as $review)
                                <figure class="rounded-lg border border-zinc-200 bg-white p-5">
                                    <p class="text-amber-500">{{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}</p>
                                    <blockquote class="mt-2 text-sm text-zinc-700">{{ $review->comment }}</blockquote>
                                    <figcaption class="mt-3 text-xs text-zinc-500">
                                        {{ $review->customer->first_name ?? $review->name }} — {{ $review->product->name ?? '' }}
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-zinc-500">{{ trans('marketplace::shop.home_sections.no_customer_reviews_yet') }}</p>
                    @endif
                    @break

                @case (HomepageSection::TYPE_WHY_SHOP_WITH_US)
                    <div class="grid gap-4 text-center md:grid-cols-4">
                        <div class="rounded-lg border border-zinc-200 bg-white p-5"><p class="text-lg font-bold text-blue-600">COD</p><p class="mt-2 text-sm font-semibold">{{ trans('marketplace::shop.home_sections.cash_on_delivery') }}</p><p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::shop.home_sections.pay_when_your_order') }}</p></div>
                        <div class="rounded-lg border border-zinc-200 bg-white p-5"><p class="text-lg font-bold text-blue-600">{{ trans('marketplace::shop.home_sections.24_48h') }}</p><p class="mt-2 text-sm font-semibold">{{ trans('marketplace::shop.home_sections.fast_delivery') }}</p><p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::shop.home_sections.across_all_moroccan_cities') }}</p></div>
                        <div class="rounded-lg border border-zinc-200 bg-white p-5"><p class="text-lg font-bold text-blue-600">{{ trans('marketplace::shop.home_sections.verified') }}</p><p class="mt-2 text-sm font-semibold">{{ trans('marketplace::shop.home_sections.buyer_protection') }}</p><p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::shop.home_sections.verified_sellers_real_reviews') }}</p></div>
                        <div class="rounded-lg border border-zinc-200 bg-white p-5"><p class="text-lg font-bold text-blue-600">{{ trans('marketplace::shop.home_sections.returns') }}</p><p class="mt-2 text-sm font-semibold">{{ trans('marketplace::shop.home_sections.easy_returns') }}</p><p class="mt-1 text-xs text-zinc-500">{{ trans('marketplace::shop.home_sections.cancel_or_return_from') }}</p></div>
                    </div>
                    @break

                @case (HomepageSection::TYPE_STATIC_CONTENT)
                @case (HomepageSection::TYPE_SERVICES_CONTENT)
                    @if ($section->setting('html'))
                        <div class="rounded-lg border border-zinc-200 bg-white p-6 text-sm text-zinc-700">{!! $section->setting('html') !!}</div>
                    @endif
                    @break

                @case (HomepageSection::TYPE_FOOTER_LINKS)
                    @php
                        $links = collect(explode("\n", (string) $section->setting('links')))
                            ->map(fn ($line) => explode('|', trim($line), 2))
                            ->filter(fn ($parts) => count($parts) === 2);
                    @endphp
                    @if ($links->isNotEmpty())
                        <div class="flex flex-wrap gap-x-8 gap-y-2">
                            @foreach ($links as $parts)
                                <a href="{{ trim($parts[1]) }}" class="text-sm text-blue-600 hover:underline">{{ trim($parts[0]) }}</a>
                            @endforeach
                        </div>
                    @endif
                    @break
            @endswitch
        </section>
    @endforeach
</div>

<script>
(function () {
    document.querySelectorAll('[data-mp-countdown]').forEach(function (el) {
        var ends = new Date(el.getAttribute('data-mp-countdown')).getTime();
        if (!ends) { return; }
        function tick() {
            var diff = Math.max(0, ends - Date.now());
            var h = Math.floor(diff / 3600000);
            var m = Math.floor(diff % 3600000 / 60000);
            var s = Math.floor(diff % 60000 / 1000);
            el.textContent = String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
            if (diff > 0) { setTimeout(tick, 1000); }
        }
        tick();
    });

    document.querySelectorAll('[data-mp-carousel]').forEach(function (car) {
        var section = car.closest('section');
        var prev = section ? section.querySelector('[data-mp-prev]') : null;
        var next = section ? section.querySelector('[data-mp-next]') : null;
        if (prev) { prev.addEventListener('click', function () { car.scrollBy({ left: -320, behavior: 'smooth' }); }); }
        if (next) { next.addEventListener('click', function () { car.scrollBy({ left: 320, behavior: 'smooth' }); }); }
    });

    document.querySelectorAll('[data-mp-dismiss]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var bar = btn.closest('.mp-notification-bar');
            if (bar) { bar.remove(); }
        });
    });

    document.querySelectorAll('[data-mp-load-more]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var grid = btn.closest('section').querySelector('[data-mp-grid]');
            var page = parseInt(btn.getAttribute('data-page'), 10) || 2;
            var sectionId = btn.getAttribute('data-section') || '';
            var perPage = btn.getAttribute('data-per-page') || 12;
            btn.disabled = true;
            btn.textContent = 'Loading...';
            fetch('{{ route('shop.marketplace.sections.products') }}?page=' + page + '&section=' + sectionId + '&limit=' + perPage, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    grid.insertAdjacentHTML('beforeend', data.html);
                    if (data.has_more) {
                        btn.setAttribute('data-page', page + 1);
                        btn.disabled = false;
                        btn.textContent = 'Show more';
                    } else {
                        btn.remove();
                    }
                })
                .catch(function () {
                    btn.disabled = false;
                    btn.textContent = 'Show more';
                });
        });
    });
})();
</script>
