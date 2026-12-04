<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\Rule;
use Simo\Marketplace\Database\Seeders\HomepageSectionSeeder;
use Simo\Marketplace\Database\Seeders\RealServicesContentSeeder;
use Simo\Marketplace\Models\HomepageSection;
use Simo\Marketplace\Repositories\HomepageSectionRepository;
use Simo\Marketplace\Support\HomepageSections;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Theme\Enums\SectionTypeEnum;
use Webkul\Theme\Repositories\SectionRepository;

class HomepageSectionController extends Controller
{
    /**
     * Sort orders the product carousel may use, mirroring the storefront toolbar.
     */
    protected const PRODUCT_SORTS = [
        'name-asc',
        'name-desc',
        'created_at-desc',
        'created_at-asc',
        'price-asc',
        'price-desc',
    ];

    /**
     * Create the controller.
     */
    public function __construct(
        protected HomepageSectionRepository $sectionRepository,
        protected SectionRepository $coreSectionRepository
    ) {}

    /**
     * One page for both homepage section systems: the theme sections from
     * Appearance and the marketplace sections, each as an accordion with
     * its own settings.
     */
    public function index()
    {
        $channel = core()->getDefaultChannel();

        $themeSections = $this->coreSectionRepository
            ->orderBy('sort_order')
            ->findWhere([
                'channel_id' => $channel->id,
                'theme_code' => $channel->theme,
            ]);

        $coreDrafts = $themeSections
            ->mapWithKeys(fn ($section) => [$section->id => $this->coreSectionRepository->hasDraft($section)])
            ->all();

        $sections = $this->sectionRepository
            ->scopeQuery(fn ($query) => $query->orderBy('sort_order')->orderBy('id'))
            ->all();

        $editLocale = app()->getLocale();

        $realServices = RealServicesContentSeeder::servicesFor($editLocale);

        return view('marketplace::admin.sections.index', compact(
            'themeSections',
            'coreDrafts',
            'sections',
            'editLocale',
            'realServices'
        ));
    }

    /**
     * Show the creation form.
     */
    public function create()
    {
        return view('marketplace::admin.sections.form', [
            'section' => new HomepageSection(['channel' => 'default', 'status' => true, 'sort_order' => 0]),
        ]);
    }

    /**
     * Store a new section.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $this->sectionRepository->create($data);

        HomepageSections::invalidate();

        return redirect()->route('admin.marketplace.sections.index')
            ->with('success', trans('marketplace::admin.sections_flash.homepage_section_created'));
    }

    /**
     * Show the edit form.
     */
    public function edit(int $id)
    {
        return view('marketplace::admin.sections.form', [
            'section' => $this->sectionRepository->findOrFail($id),
        ]);
    }

    /**
     * Update a section.
     */
    public function update(Request $request, int $id)
    {
        $data = $this->validated($request);

        $this->sectionRepository->update($data, $id);

        HomepageSections::invalidate();

        return redirect()->route('admin.marketplace.sections.index')
            ->with('success', trans('marketplace::admin.sections_flash.homepage_section_updated'));
    }

    /**
     * Delete a section.
     */
    public function destroy(int $id)
    {
        $this->sectionRepository->delete($id);

        HomepageSections::invalidate();

        return redirect()->route('admin.marketplace.sections.index')
            ->with('success', trans('marketplace::admin.sections_flash.homepage_section_deleted'));
    }

    /**
     * Toggle a section on/off.
     */
    public function toggle(int $id)
    {
        $section = $this->sectionRepository->findOrFail($id);

        $this->sectionRepository->update(['status' => ! $section->status], $id);

        HomepageSections::invalidate();

        return redirect()->route('admin.marketplace.sections.index')
            ->with('success', trans('marketplace::admin.sections_flash.homepage_section_status_updated'));
    }

    /**
     * Save one theme section from its accordion: status, sort order and the
     * options of its type, in the locale being edited. The save publishes
     * at once, like the legacy Appearance update, and drops any unpublished
     * Appearance draft so the two editors cannot disagree.
     */
    public function updateCore(Request $request, int $id)
    {
        $section = $this->coreSectionRepository->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'required|integer|min:0',
            'status' => 'nullable|boolean',
            'locale' => ['required', Rule::in(core()->getAllLocales()->pluck('code')->all())],
        ]);

        $locale = $request->input('locale');

        $options = $this->coreOptions($request, $section->type, $locale);

        $uploadRows = match ($section->type) {
            SectionTypeEnum::SERVICES_CONTENT->value => $options,
            SectionTypeEnum::IMAGE_CAROUSEL->value => $options['images'] ?? [],
            default => null,
        };

        $this->saveCoreSection($request, $section, [
            'name' => $request->input('name'),
            'sort_order' => (int) $request->input('sort_order', $section->sort_order),
            'status' => (bool) $request->input('status', false),
            'locale' => $locale,
            'options' => $options,
            'upload_rows' => $uploadRows,
        ]);

        return redirect()->route('admin.marketplace.sections.index')
            ->with('success', trans('marketplace::admin.sections_flash.theme_section_updated'));
    }

    /**
     * Flip a theme section on or off, keeping its options untouched.
     */
    public function toggleCore(int $id)
    {
        $section = $this->coreSectionRepository->findOrFail($id);

        $locale = app()->getLocale();

        $this->saveCoreSection(request(), $section, [
            'name' => $section->name,
            'sort_order' => (int) $section->sort_order,
            'status' => ! (bool) $section->status,
            'locale' => $locale,
            'options' => $section->translate($locale)?->options ?? [],
            'upload_rows' => null,
        ]);

        return redirect()->route('admin.marketplace.sections.index')
            ->with('success', trans('marketplace::admin.sections_flash.theme_section_status_updated'));
    }

    /**
     * Add the missing default marketplace sections and restore the real
     * COD services. Both seeders are idempotent.
     */
    public function restoreDefaults()
    {
        (new HomepageSectionSeeder)->run();

        (new RealServicesContentSeeder)->run();

        return redirect()->route('admin.marketplace.sections.index')
            ->with('success', trans('marketplace::admin.sections_flash.defaults_restored'));
    }

    /**
     * Write one theme section through the core repository, which sanitizes
     * the options through the section type and clears its own caches, then
     * drop any unpublished draft and clear the full-page cache.
     */
    protected function saveCoreSection(Request $request, mixed $section, array $fields): void
    {
        if (is_array($fields['upload_rows'] ?? null)) {
            $request->merge([$fields['locale'] => ['options' => $fields['upload_rows']]]);
        }

        Event::dispatch('section.update.before', $section->id);

        $this->coreSectionRepository->update([
            'locale' => $fields['locale'],
            'type' => $section->type,
            'name' => $fields['name'],
            'sort_order' => $fields['sort_order'],
            'channel_id' => $section->channel_id,
            'theme_code' => $section->theme_code,
            'status' => $fields['status'],
            $fields['locale'] => ['options' => $fields['options']],
        ], $section->id);

        $this->coreSectionRepository->discardDraft($section->id);

        Event::dispatch('section.update.after', $section);

        HomepageSections::invalidate();
    }

    /**
     * Shape the posted options of one theme section type the way the
     * storefront reads them, dropping empty rows and invalid values.
     */
    protected function coreOptions(Request $request, string $type, string $locale): array
    {
        $posted = $request->input($locale.'.options', []);

        if (! is_array($posted)) {
            return [];
        }

        return match ($type) {
            SectionTypeEnum::SERVICES_CONTENT->value => $this->serviceRows($posted),
            SectionTypeEnum::IMAGE_CAROUSEL->value => $this->imageRows($posted),
            SectionTypeEnum::STATIC_CONTENT->value => [
                'html' => (string) ($posted['html'] ?? ''),
                'css' => (string) ($posted['css'] ?? ''),
            ],
            SectionTypeEnum::PRODUCT_CAROUSEL->value => $this->productFilters($posted),
            SectionTypeEnum::CATEGORY_CAROUSEL->value => $this->categoryFilters($posted),
            SectionTypeEnum::FOOTER_LINKS->value => $this->footerColumns($request),
            default => [],
        };
    }

    /**
     * The service rows of a Services Content section, without blank rows.
     */
    protected function serviceRows(array $posted): array
    {
        $rows = [];

        foreach ($posted as $row) {
            if (! is_array($row)) {
                continue;
            }

            $row = [
                'service_icon' => trim((string) ($row['service_icon'] ?? '')),
                'title' => trim((string) ($row['title'] ?? '')),
                'description' => trim((string) ($row['description'] ?? '')),
            ];

            if ($row['title'] === '' && $row['description'] === '') {
                continue;
            }

            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * The slides of an Image Carousel section, without blank rows.
     */
    protected function imageRows(array $posted): array
    {
        $images = [];

        foreach ((array) ($posted['images'] ?? []) as $row) {
            if (! is_array($row)) {
                continue;
            }

            $row = [
                'image' => trim((string) ($row['image'] ?? '')),
                'title' => trim((string) ($row['title'] ?? '')),
                'link' => trim((string) ($row['link'] ?? '')),
            ];

            if ($row['image'] === '' && $row['title'] === '' && $row['link'] === '') {
                continue;
            }

            $images[] = $row;
        }

        return ['images' => $images];
    }

    /**
     * The title and filters of a Product Carousel section.
     */
    protected function productFilters(array $posted): array
    {
        $filters = [];

        if (in_array($posted['sort'] ?? null, self::PRODUCT_SORTS, true)) {
            $filters['sort'] = $posted['sort'];
        }

        if (is_numeric($posted['limit'] ?? null) && (int) $posted['limit'] > 0) {
            $filters['limit'] = min((int) $posted['limit'], 48);
        }

        if (is_numeric($posted['category_id'] ?? null) && (int) $posted['category_id'] > 0) {
            $filters['category_id'] = (int) $posted['category_id'];
        }

        foreach (['featured', 'new'] as $flag) {
            if (in_array($posted[$flag] ?? null, ['0', '1', 0, 1], true)) {
                $filters[$flag] = (string) $posted[$flag];
            }
        }

        return array_filter([
            'title' => trim((string) ($posted['title'] ?? '')),
            'filters' => $filters,
        ], fn ($value) => $value !== '' && $value !== []);
    }

    /**
     * The filters of a Category Carousel section.
     */
    protected function categoryFilters(array $posted): array
    {
        $filters = [];

        if (in_array($posted['sort'] ?? null, ['asc', 'desc'], true)) {
            $filters['sort'] = $posted['sort'];
        }

        if (is_numeric($posted['limit'] ?? null) && (int) $posted['limit'] > 0) {
            $filters['limit'] = min((int) $posted['limit'], 48);
        }

        $parents = array_values(array_unique(array_filter(array_map(
            'intval',
            explode(',', (string) ($posted['parent_id'] ?? ''))
        ))));

        if ($parents) {
            $filters['parent_id'] = count($parents) === 1 ? $parents[0] : $parents;
        }

        return ['filters' => $filters];
    }

    /**
     * The link columns of a Footer Links section, shaped as the numbered
     * column keys the storefront renders.
     */
    protected function footerColumns(Request $request): array
    {
        $columns = [];

        foreach ((array) $request->input('columns', []) as $index => $column) {
            $links = [];

            foreach ((array) ($column['links'] ?? []) as $link) {
                if (! is_array($link)) {
                    continue;
                }

                $link = [
                    'title' => trim((string) ($link['title'] ?? '')),
                    'url' => trim((string) ($link['url'] ?? '')),
                ];

                if ($link['title'] === '' && $link['url'] === '') {
                    continue;
                }

                $links[] = $link;
            }

            if ($links) {
                $columns['column_'.((int) $index + 1)] = $links;
            }
        }

        return $columns;
    }

    /**
     * Validate the section form, collecting the type-specific settings.
     */
    protected function validated(Request $request): array
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => ['required', Rule::in(array_keys(HomepageSection::TYPES))],
            'channel' => 'required|string|max:40',
            'sort_order' => 'required|integer|min:0',
            'status' => 'nullable|boolean',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'limit' => 'nullable|integer|min:1|max:24',
            'product_id' => 'nullable|integer|min:1',
            'ends_at' => 'nullable|date',
            'category_ids' => 'nullable|string|max:255',
            'image_url' => 'nullable|string|max:500',
            'link_url' => 'nullable|string|max:500',
            'html' => 'nullable|string|max:10000',
            'links' => 'nullable|string|max:5000',
            'text' => 'nullable|string|max:500',
            'starts_at' => 'nullable|date',
            'source' => ['nullable', Rule::in(HomepageSections::GRID_SOURCES)],
            'in_stock_only' => 'nullable|boolean',
            'show_more' => 'nullable|boolean',
            'seller_ids' => 'nullable|string|max:255',
            'slide1_image' => 'nullable|string|max:500',
            'slide1_title' => 'nullable|string|max:255',
            'slide1_link' => 'nullable|string|max:500',
            'slide2_image' => 'nullable|string|max:500',
            'slide2_title' => 'nullable|string|max:255',
            'slide2_link' => 'nullable|string|max:500',
            'slide3_image' => 'nullable|string|max:500',
            'slide3_title' => 'nullable|string|max:255',
            'slide3_link' => 'nullable|string|max:500',
        ]);

        $settings = [];

        foreach (['title', 'subtitle', 'limit', 'product_id', 'ends_at', 'category_ids', 'image_url', 'link_url', 'html', 'links', 'text', 'starts_at', 'seller_ids', 'slide1_image', 'slide1_title', 'slide1_link', 'slide2_image', 'slide2_title', 'slide2_link', 'slide3_image', 'slide3_title', 'slide3_link'] as $key) {
            if ($request->filled($key)) {
                $settings[$key] = $request->input($key);
            }
        }

        if ($request->input('type') === HomepageSection::TYPE_PRODUCT_GRID) {
            $settings['source'] = $request->input('source', 'newest');
            $settings['in_stock_only'] = $request->boolean('in_stock_only') ? '1' : '0';
            $settings['show_more'] = $request->boolean('show_more') ? '1' : '0';
        }

        return [
            'name' => $request->input('name'),
            'type' => $request->input('type'),
            'channel' => $request->input('channel'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'status' => (bool) $request->input('status', false),
            'settings' => $settings,
        ];
    }
}
