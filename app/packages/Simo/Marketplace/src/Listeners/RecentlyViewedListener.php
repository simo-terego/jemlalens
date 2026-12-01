<?php

namespace Simo\Marketplace\Listeners;

use Simo\Marketplace\Repositories\RecentlyViewedRepository;

/**
 * Records a product view for the buyer's "recently viewed" list.
 * Logged-in customers are tracked by customer id, guests by session id.
 * Only the latest 20 entries per viewer are kept.
 */
class RecentlyViewedListener
{
    /**
     * Create the listener.
     */
    public function __construct(
        protected RecentlyViewedRepository $recentlyViewedRepository
    ) {}

    /**
     * Handle the product view event.
     */
    public function handle($viewRenderEventManager): void
    {
        $product = $viewRenderEventManager->getParam('product');

        if (! $product) {
            return;
        }

        $customer = auth('customer')->user();

        $criteria = $customer
            ? ['customer_id' => $customer->id, 'product_id' => $product->id]
            : ['session_id' => session()->getId(), 'product_id' => $product->id];

        $existing = $this->recentlyViewedRepository->findOneWhere($criteria);

        if ($existing) {
            $this->recentlyViewedRepository->update(['viewed_at' => now()], $existing->id);

            return;
        }

        $this->recentlyViewedRepository->create(array_merge($criteria, [
            'viewed_at' => now(),
        ]));

        $this->recentlyViewedRepository
            ->scopeQuery(function ($query) use ($criteria) {
                $query = $query->where('product_id', '!=', $criteria['product_id']);

                if (isset($criteria['customer_id'])) {
                    $query->where('customer_id', $criteria['customer_id']);
                } else {
                    $query->where('session_id', $criteria['session_id']);
                }

                return $query->orderByDesc('viewed_at')->offset(19)->limit(100);
            })
            ->get()
            ->each(fn ($row) => $this->recentlyViewedRepository->delete($row->id));
    }
}
