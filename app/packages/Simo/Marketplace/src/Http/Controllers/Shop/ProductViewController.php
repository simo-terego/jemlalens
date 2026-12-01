<?php

namespace Simo\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\Response;
use Simo\Marketplace\Repositories\ProductViewRepository;
use Webkul\Shop\Http\Controllers\Controller;

/**
 * Counts one product page view. Hit by the tiny beacon baked into the
 * product page HTML, which runs in the visitor's browser on every load —
 * including loads served from the full-page cache, where no Laravel code
 * runs at all. Returns 204 with no content type and no-store so the
 * response itself is never page-cached and never browser-cached.
 */
class ProductViewController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected ProductViewRepository $productViewRepository
    ) {}

    /**
     * Record the view.
     */
    public function __invoke(int $id): Response
    {
        $this->productViewRepository->increment($id);

        return response()
            ->noContent()
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}
