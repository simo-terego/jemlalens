<?php

namespace Simo\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Simo\Marketplace\Models\HomepageSection;
use Simo\Marketplace\Support\HomepageSections;
use Webkul\Shop\Http\Controllers\Controller;

/**
 * Paginated product feed for a homepage product-grid section
 * (show more). Honours the section's source mode, in-stock-only
 * toggle and limit; without a valid section it falls back to the
 * newest-products grid.
 */
class SectionProductController extends Controller
{
    /**
     * Return one page of product cards as JSON.
     */
    public function index(Request $request)
    {
        $page = max(1, (int) $request->input('page', 1));
        $perPage = min(max((int) $request->input('limit', 12), 1), 24);

        $section = null;
        $sectionId = (int) $request->input('section', 0);

        if ($sectionId) {
            $section = HomepageSection::query()
                ->where('id', $sectionId)
                ->where('type', HomepageSection::TYPE_PRODUCT_GRID)
                ->first();
        }

        if (! $section) {
            $section = new HomepageSection(['settings' => ['source' => 'newest']]);
        }

        $result = HomepageSections::productGridPage($section, $page, $perPage);

        $html = '';

        foreach ($result['products'] as $product) {
            $html .= view('marketplace::shop.home.partials.product-card', ['product' => $product])->render();
        }

        return response()->json([
            'html' => $html,
            'has_more' => $result['has_more'],
        ]);
    }
}
