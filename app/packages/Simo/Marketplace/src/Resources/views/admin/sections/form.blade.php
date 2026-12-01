<x-admin::layouts>
    <x-slot:title>
        {{ $section->exists ? 'Edit Homepage Section' : 'Add Homepage Section' }}
    </x-slot>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ $section->exists ? 'Edit Homepage Section' : 'Add Homepage Section' }}</p>

    @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $section->exists ? route('admin.marketplace.sections.update', $section->id) : route('admin.marketplace.sections.store') }}" class="mt-6 max-w-3xl space-y-5 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        @csrf
        @if ($section->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.name') }}</label>
                <input type="text" name="name" value="{{ old('name', $section->name) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.type') }}</label>
                <select name="type" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                    @foreach (\Simo\Marketplace\Models\HomepageSection::TYPES as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $section->type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.channel') }}</label>
                <input type="text" name="channel" value="{{ old('channel', $section->channel) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.sort_order') }}</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}" min="0" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                <p class="mt-1 text-xs text-gray-500">{{ trans('marketplace::admin.sections_form.lower_numbers_show_first') }}</p>
            </div>
        </div>

        <div>
            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                <input type="checkbox" name="status" value="1" @checked(old('status', $section->status))> {{ trans('marketplace::admin.sections_form.active_show_on_homepage') }}
            </label>
        </div>

        <hr class="border-gray-200 dark:border-gray-800">

        <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_form.section_settings') }}</p>
        <p class="text-xs text-gray-500">{{ trans('marketplace::admin.sections_form.fill_only_the_fields') }}</p>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.title') }}</label>
                <input type="text" name="title" value="{{ old('title', $section->setting('title')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.subtitle') }}</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $section->setting('subtitle')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.limit_products_reviews') }}</label>
                <input type="number" name="limit" value="{{ old('limit', $section->setting('limit')) }}" min="1" max="24" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.deal_product_id_countdown') }}</label>
                <input type="number" name="product_id" value="{{ old('product_id', $section->setting('product_id')) }}" min="1" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.deal_ends_at_countdown') }}</label>
                <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $section->setting('ends_at') ? date('Y-m-d\TH:i', strtotime($section->setting('ends_at'))) : '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.category_ids_comma_separated') }}</label>
                <input type="text" name="category_ids" value="{{ old('category_ids', $section->setting('category_ids')) }}" placeholder="{{ trans('marketplace::admin.sections_form.e_g_2_5') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.image_url_banner_slider') }}</label>
                <input type="text" name="image_url" value="{{ old('image_url', $section->setting('image_url')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.link_url_banner_slider') }}</label>
                <input type="text" name="link_url" value="{{ old('link_url', $section->setting('link_url')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>
        </div>

        <hr class="border-gray-200 dark:border-gray-800">

        <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_form.notification_bar') }}</p>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.bar_text') }}</label>
                <input type="text" name="text" value="{{ old('text', $section->setting('text')) }}" placeholder="{{ trans('marketplace::admin.sections_form.e_g_free_delivery') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.show_from_optional') }}</label>
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $section->setting('starts_at') ? date('Y-m-d\TH:i', strtotime($section->setting('starts_at'))) : '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>
        </div>
        <p class="text-xs text-gray-500">{{ trans('marketplace::admin.sections_form.the_bar_uses_the') }}</p>

        <hr class="border-gray-200 dark:border-gray-800">

        <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_form.product_grid') }}</p>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.source') }}</label>
                <select name="source" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                    @foreach (['newest' => 'Newest', 'best_sellers' => 'Best sellers', 'discounted' => 'Discounted (on sale)', 'top_rated' => 'Top rated'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('source', $section->setting('source', 'newest')) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-6 pb-2">
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                    <input type="checkbox" name="in_stock_only" value="1" @checked(old('in_stock_only', $section->setting('in_stock_only')))> {{ trans('marketplace::admin.sections_form.in_stock_only') }}
                </label>
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                    <input type="checkbox" name="show_more" value="1" @checked(old('show_more', $section->setting('show_more', '1')))> {{ trans('marketplace::admin.sections_form.show_more_button') }}
                </label>
            </div>
        </div>

        <hr class="border-gray-200 dark:border-gray-800">

        <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_form.top_stores') }}</p>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.seller_ids_comma_separated') }}</label>
            <input type="text" name="seller_ids" value="{{ old('seller_ids', $section->setting('seller_ids')) }}" placeholder="{{ trans('marketplace::admin.sections_form.e_g_2_1') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.html_content_static_services') }}</label>
            <textarea name="html" rows="4" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">{{ old('html', $section->setting('html')) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.links_one_per_line') }}</label>
            <textarea name="links" rows="4" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">{{ old('links', $section->setting('links')) }}</textarea>
        </div>

        <hr class="border-gray-200 dark:border-gray-800">

        <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_form.slider_banners_up_to') }}</p>

        @foreach ([1, 2, 3] as $n)
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.slide_n_image_url', ['n' => $n]) }}</label>
                    <input type="text" name="slide{{ $n }}_image" value="{{ old('slide'.$n.'_image', $section->setting('slide'.$n.'_image')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.slide_n_title', ['n' => $n]) }}</label>
                    <input type="text" name="slide{{ $n }}_title" value="{{ old('slide'.$n.'_title', $section->setting('slide'.$n.'_title')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.slide_n_link', ['n' => $n]) }}</label>
                    <input type="text" name="slide{{ $n }}_link" value="{{ old('slide'.$n.'_link', $section->setting('slide'.$n.'_link')) }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                </div>
            </div>
        @endforeach

        <div class="flex gap-3">
            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::admin.sections_form.save_section') }}</button>
            <a href="{{ route('admin.marketplace.sections.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">{{ trans('marketplace::admin.sections_form.cancel') }}</a>
        </div>
    </form>
</x-admin::layouts>
