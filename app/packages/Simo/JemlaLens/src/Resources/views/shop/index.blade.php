{{--
    JemlaLens landing — Stage B.
    Design tokens: packages/Simo/JemlaLens/README-DESIGN.md
    Colours are plain CSS classes (.jl-*) because the Shop Tailwind build
    does not scan this package, so arbitrary values like bg-[#0A7A68]
    would silently not exist. Layout/spacing classes are standard Tailwind
    already present in the compiled shop CSS.
    Links use url('jemlalens/...') on purpose: the page must render HTTP 200
    even before the Stage C route files are wired into the provider.
    The upload form posts to POST /jemlalens/search-image (route
    shop.jemlalens.search.run, Routes/search-routes.php) — it 404s until
    that file is wired; see README-DESIGN.md §6.
--}}
<x-shop::layouts :has-feature="false">
    <x-slot:title>
        {{ trans('jemlalens::app.seo.meta_title') }}
    </x-slot>

    @push('meta')
        @php
            $canonicalUrl = route('shop.jemlalens.index');
            $logoUrl = asset('images/logo-jemlalens.png');
            $ogLocales = ['ar' => 'ar_AR', 'fr' => 'fr_FR', 'en' => 'en_US'];
            $currentLocale = app()->getLocale();
            $jsonLd = [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'Organization',
                        'name' => 'JemlaLens',
                        'alternateName' => 'جملة لينس',
                        'url' => url('/'),
                        'logo' => $logoUrl,
                        'description' => trans('jemlalens::app.seo.meta_description'),
                    ],
                    [
                        '@type' => 'WebSite',
                        'name' => 'JemlaLens',
                        'alternateName' => 'جملة لينس',
                        'url' => url('/'),
                        'inLanguage' => ['ar', 'fr', 'en'],
                    ],
                ],
            ];
        @endphp
        <meta name="description" content="{{ trans('jemlalens::app.seo.meta_description') }}">
        <link rel="canonical" href="{{ $canonicalUrl }}">
        <link rel="alternate" hreflang="ar" href="{{ $canonicalUrl }}?locale=ar">
        <link rel="alternate" hreflang="fr" href="{{ $canonicalUrl }}?locale=fr">
        <link rel="alternate" hreflang="en" href="{{ $canonicalUrl }}?locale=en">
        <link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl }}?locale=fr">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ trans('jemlalens::app.seo.og_title') }}">
        <meta property="og:description" content="{{ trans('jemlalens::app.seo.og_description') }}">
        <meta property="og:url" content="{{ $canonicalUrl }}">
        <meta property="og:image" content="{{ $logoUrl }}">
        <meta property="og:locale" content="{{ $ogLocales[$currentLocale] ?? 'fr_FR' }}">
        @foreach ($ogLocales as $code => $ogLocale)
            @if ($code !== $currentLocale)
                <meta property="og:locale:alternate" content="{{ $ogLocale }}">
            @endif
        @endforeach
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ trans('jemlalens::app.seo.og_title') }}">
        <meta name="twitter:description" content="{{ trans('jemlalens::app.seo.og_description') }}">
        <meta name="twitter:image" content="{{ $logoUrl }}">
        <script type="application/ld+json">
            {!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
        </script>
    @endpush

    @push('styles')
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800&family=Inter:wght@400;500;600&display=swap">
        <style>
            body { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; }
            html[lang="ar"] body { font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif; }
            .jl-display { font-family: 'Cairo', 'Inter', 'Segoe UI', sans-serif; }
            .jl-page { background: #FAF6F0; color: #1E293B; }
            .jl-surface { background: #FFFFFF; }
            .jl-tint { background: #E7F3F0; }
            .jl-orange-tint { background: #FDF1E3; }
            .jl-primary-text { color: #0A7A68; }
            .jl-primary-dark-text { color: #025D4E; }
            .jl-accent-text { color: #C96A12; }
            .jl-muted { color: #64748B; }
            .jl-border { border: 1px solid #E9E2D6; }
            .jl-btn { display: inline-block; border-radius: .5rem; padding: .7rem 1.4rem; font-weight: 600; font-size: .95rem; line-height: 1.25; text-align: center; }
            .jl-btn-primary { background-color: #0A7A68; color: #fff; }
            .jl-btn-primary:hover { background-color: #025D4E; }
            .jl-btn-accent { background-color: #F18B27; color: #fff; }
            .jl-btn-accent:hover { background-color: #D97A16; }
            .jl-btn-ghost { background: #fff; color: #1E293B; border: 1px solid #E9E2D6; }
            .jl-btn-ghost:hover { background: #FAF6F0; }
            .jl-step-num { display: inline-flex; align-items: center; justify-content: center; width: 2.75rem; height: 2.75rem; border-radius: 9999px; background-color: #0A7A68; color: #fff; font-weight: 800; font-size: 1.15rem; }
            .jl-step-num-orange { background-color: #F18B27; }
            .jl-input { display: block; width: 100%; border: 1px solid #E9E2D6; border-radius: .5rem; background: #fff; padding: .7rem .9rem; font-size: .95rem; }
        </style>
    @endpush

    <div class="jl-page">
        {{-- Hero + photo upload --}}
        <section id="search" class="mx-auto max-w-5xl px-4 py-10 text-center sm:py-14">
            <img
                src="{{ asset('images/logo-jemlalens.png') }}"
                alt="JemlaLens — جملة لينس"
                width="1920"
                height="1280"
                class="mx-auto h-24 w-auto"
            >

            <h1 class="jl-display mt-6 text-3xl font-bold leading-snug sm:text-4xl">{{ trans('jemlalens::app.shop.tagline') }}</h1>

            <p class="mx-auto mt-3 max-w-2xl text-base jl-muted">{{ trans('jemlalens::app.landing.upload_hint') }}</p>

            {{-- Posts to POST /jemlalens/search-image (shop.jemlalens.search.run).
                 404s until Routes/search-routes.php is wired — see README-DESIGN.md §6. --}}
            <form
                action="{{ url('jemlalens/search-image') }}"
                method="POST"
                enctype="multipart/form-data"
                class="jl-surface jl-border mx-auto mt-8 max-w-xl rounded-lg p-5 text-start"
            >
                @csrf

                <label for="jl-photo" class="jl-display block text-base font-bold">
                    {{ trans('jemlalens::app.landing.upload_title') }}
                </label>

                <input
                    id="jl-photo"
                    name="image"
                    type="file"
                    accept="image/*"
                    required
                    class="jl-input mt-3"
                >

                <p class="mt-2 text-sm jl-muted">{{ trans('jemlalens::app.landing.upload_formats') }}</p>

                <button type="submit" class="jl-btn jl-btn-accent mt-4 w-full">
                    {{ trans('jemlalens::app.landing.upload_button') }}
                </button>
            </form>

            <p class="mt-4 text-sm jl-muted">
                {{ trans('jemlalens::app.landing.or_browse') }}
                —
                <a href="{{ url('jemlalens/suppliers') }}" class="jl-primary-text font-semibold underline">{{ trans('jemlalens::app.catalog.suppliers') }}</a>
                ·
                <a href="{{ url('jemlalens/offers') }}" class="jl-primary-text font-semibold underline">{{ trans('jemlalens::app.catalog.offers') }}</a>
            </p>
        </section>

        {{-- How it works --}}
        <section class="mx-auto max-w-5xl px-4 py-10">
            <h2 class="jl-display text-center text-2xl font-bold">{{ trans('jemlalens::app.landing.how_title') }}</h2>
            <p class="mt-2 text-center jl-muted">{{ trans('jemlalens::app.landing.how_subtitle') }}</p>

            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                <div class="jl-surface jl-border rounded-lg p-5 text-center">
                    <span class="jl-step-num">1</span>
                    <h3 class="jl-display mt-4 text-lg font-bold">{{ trans('jemlalens::app.landing.step1_title') }}</h3>
                    <p class="mt-2 text-sm jl-muted">{{ trans('jemlalens::app.landing.step1_text') }}</p>
                </div>
                <div class="jl-surface jl-border rounded-lg p-5 text-center">
                    <span class="jl-step-num">2</span>
                    <h3 class="jl-display mt-4 text-lg font-bold">{{ trans('jemlalens::app.landing.step2_title') }}</h3>
                    <p class="mt-2 text-sm jl-muted">{{ trans('jemlalens::app.landing.step2_text') }}</p>
                </div>
                <div class="jl-surface jl-border rounded-lg p-5 text-center">
                    <span class="jl-step-num jl-step-num-orange">3</span>
                    <h3 class="jl-display mt-4 text-lg font-bold">{{ trans('jemlalens::app.landing.step3_title') }}</h3>
                    <p class="mt-2 text-sm jl-muted">{{ trans('jemlalens::app.landing.step3_text') }}</p>
                </div>
            </div>
        </section>

        {{-- Supplier categories preview --}}
        <section class="mx-auto max-w-5xl px-4 py-10">
            <h2 class="jl-display text-center text-2xl font-bold">{{ trans('jemlalens::app.landing.categories_title') }}</h2>
            <p class="mx-auto mt-2 max-w-2xl text-center jl-muted">{{ trans('jemlalens::app.landing.categories_subtitle') }}</p>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['name' => trans('jemlalens::app.landing.cat_clothing'), 'note' => trans('jemlalens::app.landing.cat_clothing_note')],
                    ['name' => trans('jemlalens::app.landing.cat_home'), 'note' => trans('jemlalens::app.landing.cat_home_note')],
                    ['name' => trans('jemlalens::app.landing.cat_cosmetics'), 'note' => trans('jemlalens::app.landing.cat_cosmetics_note')],
                    ['name' => trans('jemlalens::app.landing.cat_electronics'), 'note' => trans('jemlalens::app.landing.cat_electronics_note')],
                    ['name' => trans('jemlalens::app.landing.cat_food'), 'note' => trans('jemlalens::app.landing.cat_food_note')],
                    ['name' => trans('jemlalens::app.landing.cat_argan'), 'note' => trans('jemlalens::app.landing.cat_argan_note')],
                ] as $category)
                    <div class="jl-surface jl-border rounded-lg p-5 text-center">
                        <h3 class="jl-display text-lg font-bold">{{ $category['name'] }}</h3>
                        <p class="mt-1 text-sm jl-muted">{{ $category['note'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Guaranteed order --}}
        <section class="mx-auto max-w-5xl px-4 py-10">
            <div class="jl-surface jl-border rounded-lg p-6 sm:p-8">
                <h2 class="jl-display text-center text-2xl font-bold">{{ trans('jemlalens::app.landing.guaranteed_title') }}</h2>
                <p class="mt-2 text-center jl-muted">{{ trans('jemlalens::app.landing.guaranteed_subtitle') }}</p>

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="text-center">
                        <span class="jl-step-num">1</span>
                        <h3 class="jl-display mt-3 font-bold">{{ trans('jemlalens::app.landing.gstep1_title') }}</h3>
                        <p class="mt-1 text-sm jl-muted">{{ trans('jemlalens::app.landing.gstep1_text') }}</p>
                    </div>
                    <div class="text-center">
                        <span class="jl-step-num">2</span>
                        <h3 class="jl-display mt-3 font-bold">{{ trans('jemlalens::app.landing.gstep2_title') }}</h3>
                        <p class="mt-1 text-sm jl-muted">{{ trans('jemlalens::app.landing.gstep2_text') }}</p>
                    </div>
                    <div class="text-center">
                        <span class="jl-step-num">3</span>
                        <h3 class="jl-display mt-3 font-bold">{{ trans('jemlalens::app.landing.gstep3_title') }}</h3>
                        <p class="mt-1 text-sm jl-muted">{{ trans('jemlalens::app.landing.gstep3_text') }}</p>
                    </div>
                    <div class="text-center">
                        <span class="jl-step-num jl-step-num-orange">4</span>
                        <h3 class="jl-display mt-3 font-bold">{{ trans('jemlalens::app.landing.gstep4_title') }}</h3>
                        <p class="mt-1 text-sm jl-muted">{{ trans('jemlalens::app.landing.gstep4_text') }}</p>
                    </div>
                </div>

                <div class="jl-orange-tint mt-8 rounded-lg p-5 text-center">
                    <p class="jl-display text-lg font-bold jl-accent-text">{{ trans('jemlalens::app.landing.fee_title') }}</p>
                    <p class="mt-1 text-sm">{{ trans('jemlalens::app.landing.fee_text') }}</p>
                    <p class="mt-2 text-sm jl-muted">{{ trans('jemlalens::app.landing.fee_note') }}</p>
                </div>
            </div>
        </section>

        {{-- Trust / verified suppliers --}}
        <section class="mx-auto max-w-5xl px-4 py-10">
            <h2 class="jl-display text-center text-2xl font-bold">{{ trans('jemlalens::app.landing.trust_title') }}</h2>

            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                <div class="jl-tint rounded-lg p-5 text-center">
                    <h3 class="jl-display text-lg font-bold jl-primary-dark-text">{{ trans('jemlalens::app.landing.trust_verified_title') }}</h3>
                    <p class="mt-2 text-sm jl-muted">{{ trans('jemlalens::app.landing.trust_verified_text') }}</p>
                </div>
                <div class="jl-tint rounded-lg p-5 text-center">
                    <h3 class="jl-display text-lg font-bold jl-primary-dark-text">{{ trans('jemlalens::app.landing.trust_pay_title') }}</h3>
                    <p class="mt-2 text-sm jl-muted">{{ trans('jemlalens::app.landing.trust_pay_text') }}</p>
                </div>
                <div class="jl-tint rounded-lg p-5 text-center">
                    <h3 class="jl-display text-lg font-bold jl-primary-dark-text">{{ trans('jemlalens::app.landing.trust_free_title') }}</h3>
                    <p class="mt-2 text-sm jl-muted">{{ trans('jemlalens::app.landing.trust_free_text') }}</p>
                </div>
            </div>
        </section>

        {{-- Closing CTA --}}
        <section class="mx-auto max-w-5xl px-4 pb-14 pt-4 text-center">
            <h2 class="jl-display text-2xl font-bold">{{ trans('jemlalens::app.landing.cta_title') }}</h2>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="#search" class="jl-btn jl-btn-primary">{{ trans('jemlalens::app.landing.cta_button') }}</a>
                <a href="{{ url('jemlalens/suppliers') }}" class="jl-btn jl-btn-ghost">{{ trans('jemlalens::app.landing.cta_browse') }}</a>
            </div>
        </section>
    </div>
</x-shop::layouts>
