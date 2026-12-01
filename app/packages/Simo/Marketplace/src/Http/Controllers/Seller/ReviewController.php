<?php

namespace Simo\Marketplace\Http\Controllers\Seller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Simo\Marketplace\Repositories\ReviewReplyRepository;
use Webkul\Product\Models\ProductReviewProxy;
use Webkul\Shop\Http\Controllers\Controller;

/**
 * Reviews left on the seller's products, with the seller's reply.
 */
class ReviewController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected ReviewReplyRepository $reviewReplyRepository
    ) {}

    /**
     * List reviews on the seller's products, newest first, paginated.
     */
    public function index()
    {
        $seller = auth('seller')->user();

        $productIds = DB::table('products')
            ->where('seller_id', $seller->id)
            ->pluck('id')
            ->all();

        $reviews = ProductReviewProxy::modelClass()::query()
            ->with(['product', 'customer'])
            ->whereIn('product_id', $productIds)
            ->orderByDesc('id')
            ->paginate(10);

        $replies = $reviews->isNotEmpty()
            ? $this->reviewReplyRepository
                ->findWhereIn('review_id', $reviews->pluck('id')->all())
                ->keyBy('review_id')
            : collect();

        return view('marketplace::seller.reviews.index', [
            'seller' => $seller,
            'reviews' => $reviews,
            'replies' => $replies,
        ]);
    }

    /**
     * Save (or replace) the seller's reply to a review on their product.
     */
    public function reply(Request $request, int $id)
    {
        $seller = auth('seller')->user();

        $request->validate([
            'reply' => 'required|string|max:1000',
        ]);

        $productIds = DB::table('products')
            ->where('seller_id', $seller->id)
            ->pluck('id')
            ->all();

        $review = ProductReviewProxy::modelClass()::query()
            ->where('id', $id)
            ->whereIn('product_id', $productIds)
            ->firstOrFail();

        $existing = $this->reviewReplyRepository->findOneWhere(['review_id' => $review->id]);

        if ($existing) {
            $this->reviewReplyRepository->update([
                'reply' => $request->input('reply'),
            ], $existing->id);
        } else {
            $this->reviewReplyRepository->create([
                'review_id' => $review->id,
                'seller_id' => $seller->id,
                'reply' => $request->input('reply'),
            ]);
        }

        return redirect()->route('shop.marketplace.seller.reviews.index')
            ->with('success', trans('marketplace::seller.reviews_flash.reply_saved'));
    }
}
