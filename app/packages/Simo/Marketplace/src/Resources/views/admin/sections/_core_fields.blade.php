{{-- Settings of one theme (core) section, edited in $locale. Shared shape
with the storefront: services are a flat list of rows, carousel slides sit
under options[images], carousels use options[filters], footer links use
top-level columns that the controller shapes into column_N keys. --}}
@php($type = $coreSection->type)
@php($opts = $options ?? [])

@if ($type === 'services_content')
    @php($services = $opts['services'] ?? $realServices)
    <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_unified.services') }}</p>
    @foreach ([0, 1, 2] as $i)
        @php($service = $services[$i] ?? [])
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.service_icon') }}</label>
                <input type="text" name="{{ $locale }}[options][{{ $i }}][service_icon]" value="{{ old($locale.'.options.'.$i.'.service_icon', $service['service_icon'] ?? '') }}" placeholder="icon-truck" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.service_title') }}</label>
                <input type="text" name="{{ $locale }}[options][{{ $i }}][title]" value="{{ old($locale.'.options.'.$i.'.title', $service['title'] ?? '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.service_description') }}</label>
                <input type="text" name="{{ $locale }}[options][{{ $i }}][description]" value="{{ old($locale.'.options.'.$i.'.description', $service['description'] ?? '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>
        </div>
    @endforeach
@elseif ($type === 'image_carousel')
    @php($slides = $opts['images'] ?? [])
    <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_unified.slides') }}</p>
    @foreach ([0, 1, 2, 3] as $i)
        @php($slide = $slides[$i] ?? [])
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.slide_image') }}</label>
                <input type="text" name="{{ $locale }}[options][images][{{ $i }}][image]" value="{{ old($locale.'.options.images.'.$i.'.image', $slide['image'] ?? '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.slide_title') }}</label>
                <input type="text" name="{{ $locale }}[options][images][{{ $i }}][title]" value="{{ old($locale.'.options.images.'.$i.'.title', $slide['title'] ?? '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.slide_link') }}</label>
                <input type="text" name="{{ $locale }}[options][images][{{ $i }}][link]" value="{{ old($locale.'.options.images.'.$i.'.link', $slide['link'] ?? '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>
        </div>
    @endforeach
@elseif ($type === 'static_content')
    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.html_code') }}</label>
        <textarea name="{{ $locale }}[options][html]" rows="6" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">{{ old($locale.'.options.html', $opts['html'] ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.css_code') }}</label>
        <textarea name="{{ $locale }}[options][css]" rows="4" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">{{ old($locale.'.options.css', $opts['css'] ?? '') }}</textarea>
    </div>
@elseif ($type === 'product_carousel')
    @php($filters = $opts['filters'] ?? [])
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.carousel_title') }}</label>
            <input type="text" name="{{ $locale }}[options][title]" value="{{ old($locale.'.options.title', $opts['title'] ?? '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.sort_by') }}</label>
            <select name="{{ $locale }}[options][sort]" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                <option value=""></option>
                @foreach (['name-asc' => 'product::app.sort-by.options.from-a-z', 'name-desc' => 'product::app.sort-by.options.from-z-a', 'created_at-desc' => 'product::app.sort-by.options.latest-first', 'created_at-asc' => 'product::app.sort-by.options.oldest-first', 'price-asc' => 'product::app.sort-by.options.cheapest-first', 'price-desc' => 'product::app.sort-by.options.expensive-first'] as $value => $label)
                    <option value="{{ $value }}" @selected(old($locale.'.options.sort', $filters['sort'] ?? '') === $value)>{{ trans($label) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.limit_products_reviews') }}</label>
            <input type="number" name="{{ $locale }}[options][limit]" value="{{ old($locale.'.options.limit', $filters['limit'] ?? '') }}" min="1" max="48" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.category_id') }}</label>
            <input type="number" name="{{ $locale }}[options][category_id]" value="{{ old($locale.'.options.category_id', $filters['category_id'] ?? '') }}" min="1" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.featured') }}</label>
            <select name="{{ $locale }}[options][featured]" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                <option value=""></option>
                <option value="1" @selected(old($locale.'.options.featured', $filters['featured'] ?? '') === '1')>{{ trans('marketplace::admin.sections_unified.yes') }}</option>
                <option value="0" @selected(old($locale.'.options.featured', $filters['featured'] ?? '') === '0')>{{ trans('marketplace::admin.sections_unified.no') }}</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.new_products') }}</label>
            <select name="{{ $locale }}[options][new]" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                <option value=""></option>
                <option value="1" @selected(old($locale.'.options.new', $filters['new'] ?? '') === '1')>{{ trans('marketplace::admin.sections_unified.yes') }}</option>
                <option value="0" @selected(old($locale.'.options.new', $filters['new'] ?? '') === '0')>{{ trans('marketplace::admin.sections_unified.no') }}</option>
            </select>
        </div>
    </div>
@elseif ($type === 'category_carousel')
    @php($filters = $opts['filters'] ?? [])
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.sort_by') }}</label>
            <select name="{{ $locale }}[options][sort]" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                <option value=""></option>
                <option value="asc" @selected(old($locale.'.options.sort', $filters['sort'] ?? '') === 'asc')>{{ trans('marketplace::admin.sections_unified.ascending') }}</option>
                <option value="desc" @selected(old($locale.'.options.sort', $filters['sort'] ?? '') === 'desc')>{{ trans('marketplace::admin.sections_unified.descending') }}</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.limit_products_reviews') }}</label>
            <input type="number" name="{{ $locale }}[options][limit]" value="{{ old($locale.'.options.limit', $filters['limit'] ?? '') }}" min="1" max="48" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.parent_categories') }}</label>
            <input type="text" name="{{ $locale }}[options][parent_id]" value="{{ old($locale.'.options.parent_id', is_array($filters['parent_id'] ?? null) ? implode(',', $filters['parent_id']) : ($filters['parent_id'] ?? '')) }}" placeholder="{{ trans('marketplace::admin.sections_form.e_g_2_5') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
        </div>
    </div>
@elseif ($type === 'footer_links')
    @foreach ([1, 2] as $col)
        <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_unified.column_n', ['n' => $col]) }}</p>
        @php($links = $opts['column_'.$col] ?? [])
        @foreach ([0, 1, 2, 3] as $j)
            @php($link = $links[$j] ?? [])
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.link_title') }}</label>
                    <input type="text" name="columns[{{ $col - 1 }}][links][{{ $j }}][title]" value="{{ old('columns.'.($col - 1).'.links.'.$j.'.title', $link['title'] ?? '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_unified.link_url') }}</label>
                    <input type="text" name="columns[{{ $col - 1 }}][links][{{ $j }}][url]" value="{{ old('columns.'.($col - 1).'.links.'.$j.'.url', $link['url'] ?? '') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                </div>
            </div>
        @endforeach
    @endforeach
@endif
