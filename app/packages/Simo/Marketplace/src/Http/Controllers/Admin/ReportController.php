<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Simo\Marketplace\Models\CashMovement;
use Simo\Marketplace\Repositories\CashMovementRepository;
use Simo\Marketplace\Repositories\CodCaseRepository;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Sales\Repositories\OrderItemRepository;
use Webkul\Sales\Repositories\OrderRepository;

class ReportController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected OrderRepository $orderRepository,
        protected OrderItemRepository $orderItemRepository,
        protected CodCaseRepository $codCaseRepository,
        protected CashMovementRepository $cashMovementRepository
    ) {}

    /**
     * Sales, commission, COD case and cash settlement totals.
     */
    public function index()
    {
        $orders = $this->orderRepository->all();

        $validOrders = $orders->where('status', '!=', 'canceled');

        $salesTotal = (float) $validOrders->sum('grand_total');

        $ordersCount = $validOrders->count();

        $movements = $this->cashMovementRepository->all();

        $recentOrders = $this->orderRepository
            ->scopeQuery(fn ($query) => $query->orderByDesc('id'))
            ->paginate(15);

        return view('marketplace::admin.reports.index', [
            'salesTotal' => $salesTotal,
            'ordersCount' => $ordersCount,
            'averageOrder' => $ordersCount ? $salesTotal / $ordersCount : 0,
            'commissionTotal' => (float) $this->orderItemRepository->all()->sum('commission_amount'),
            'casesByStatus' => $this->codCaseRepository->all()->groupBy('status')->map->count()->sortKeys(),
            'collectedAccepted' => (float) $movements
                ->where('type', CashMovement::TYPE_COLLECTED)
                ->where('status', CashMovement::STATUS_ACCEPTED)
                ->sum('amount'),
            'handedOverPending' => (float) $movements
                ->where('type', CashMovement::TYPE_HANDED_OVER)
                ->where('status', CashMovement::STATUS_PENDING)
                ->sum('amount'),
            'handedOverAccepted' => (float) $movements
                ->where('type', CashMovement::TYPE_HANDED_OVER)
                ->where('status', CashMovement::STATUS_ACCEPTED)
                ->sum('amount'),
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * Export all orders as CSV.
     */
    public function export()
    {
        $orders = $this->orderRepository->all()->sortByDesc('id');

        $fileName = 'marketplace-reports-'.now()->toDateString().'.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                trans('marketplace::reports.order'),
                trans('marketplace::reports.date'),
                trans('marketplace::reports.customer'),
                trans('marketplace::reports.status'),
                trans('marketplace::reports.total'),
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->increment_id,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->customer_email,
                    $order->status,
                    $order->grand_total,
                ]);
            }

            fclose($handle);
        }, $fileName, ['Content-Type' => 'text/csv']);
    }
}
