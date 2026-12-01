<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Simo\Marketplace\Models\HomepageSection;
use Simo\Marketplace\Repositories\HomepageSectionRepository;
use Simo\Marketplace\Support\HomepageSections;
use Webkul\Admin\Http\Controllers\Controller;

class HomepageSectionController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected HomepageSectionRepository $sectionRepository
    ) {}

    /**
     * List sections, paginated, in display order.
     */
    public function index()
    {
        $sections = $this->sectionRepository
            ->scopeQuery(fn ($query) => $query->orderBy('sort_order')->orderBy('id'))
            ->paginate(15);

        return view('marketplace::admin.sections.index', compact('sections'));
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
