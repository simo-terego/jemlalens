<?php

namespace Simo\Marketplace\Listeners;

use Simo\Marketplace\Repositories\CodCaseRepository;
use Simo\Marketplace\Support\Operations\CodPipeline;
use Webkul\Sales\Models\Order;

class CodCaseListener
{
    /**
     * Open a CRM case for every new cash-on-delivery order.
     *
     * The phone-risk flag is advisory only: it marks the case so the call
     * queue can prioritize it. It never refuses or blocks an order.
     */
    public function handle($order): void
    {
        if (! $order instanceof Order) {
            return;
        }

        if (($order->payment?->method ?? null) !== 'cashondelivery') {
            return;
        }

        if ($order->status !== Order::STATUS_PENDING) {
            return;
        }

        $case = CodPipeline::createCaseForOrder($order);

        if (! $case->customer_phone) {
            return;
        }

        $badCases = CodPipeline::priorBadCasesForPhone($case->customer_phone, $case->id);

        if ($badCases >= CodPipeline::phoneRiskThreshold()) {
            app(CodCaseRepository::class)->update(['at_risk' => true], $case->id);
        }
    }
}
