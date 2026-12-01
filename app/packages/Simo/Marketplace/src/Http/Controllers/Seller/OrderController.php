<?php

namespace Simo\Marketplace\Http\Controllers\Seller;

use Simo\Marketplace\Models\ReturnRequest;
use Simo\Marketplace\Repositories\ReturnRequestRepository;
use Webkul\Sales\Repositories\OrderItemRepository;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Shop\Http\Controllers\Controller;

class OrderController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected OrderRepository $orderRepository,
        protected OrderItemRepository $orderItemRepository,
        protected ReturnRequestRepository $returnRequestRepository
    ) {}

    /**
     * List orders containing the seller's items.
     */
    public function index()
    {
        $seller = auth('seller')->user();

        $items = $this->orderItemRepository->findWhere(['seller_id' => $seller->id]);

        $orderIds = $items->pluck('order_id')->unique()->all();

        $orders = $orderIds
            ? $this->orderRepository->findWhereIn('id', $orderIds)->sortByDesc('id')
            : collect();

        $itemsByOrder = $items->groupBy('order_id');

        $pendingRequestsByOrder = $orderIds
            ? ReturnRequest::query()
                ->whereIn('order_id', $orderIds)
                ->where('status', ReturnRequest::STATUS_PENDING)
                ->selectRaw('order_id, COUNT(*) as total')
                ->groupBy('order_id')
                ->pluck('total', 'order_id')
            : collect();

        return view('marketplace::seller.orders.index', [
            'seller' => $seller,
            'orders' => $orders,
            'itemsByOrder' => $itemsByOrder,
            'pendingRequestsByOrder' => $pendingRequestsByOrder,
        ]);
    }

    /**
     * Show one order, restricted to the seller's own items.
     */
    public function show(int $id)
    {
        $seller = auth('seller')->user();

        $order = $this->orderRepository->findOrFail($id);

        $items = $this->orderItemRepository->findWhere([
            'order_id' => $id,
            'seller_id' => $seller->id,
        ]);

        if ($items->isEmpty()) {
            abort(403);
        }

        $returnRequests = $this->returnRequestRepository
            ->scopeQuery(fn ($query) => $query->with('customer')->where('order_id', $id)->orderByDesc('id'))
            ->paginate(10);

        return view('marketplace::seller.orders.view', [
            'seller' => $seller,
            'order' => $order,
            'items' => $items,
            'returnRequests' => $returnRequests,
        ]);
    }
}
