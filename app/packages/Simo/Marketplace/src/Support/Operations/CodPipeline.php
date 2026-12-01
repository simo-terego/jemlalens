<?php

namespace Simo\Marketplace\Support\Operations;

use Simo\Marketplace\Models\CashMovement;
use Simo\Marketplace\Models\CodCase;
use Simo\Marketplace\Models\Shipment;
use Simo\Marketplace\Repositories\CallLogRepository;
use Simo\Marketplace\Repositories\CashMovementRepository;
use Simo\Marketplace\Repositories\CodCaseRepository;
use Simo\Marketplace\Repositories\ShipmentRepository;
use Simo\Marketplace\Repositories\TrackingEventRepository;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Repositories\OrderRepository;

class CodPipeline
{
    /**
     * Human labels for every pipeline stage.
     */
    public const STAGE_LABELS = [
        CodCase::STAGE_NEW => 'New',
        CodCase::STAGE_CALLING => 'Calling',
        CodCase::STAGE_CONFIRMED => 'Confirmed',
        CodCase::STAGE_READY_TO_SHIP => 'Ready to ship',
        CodCase::STAGE_DISPATCHED => 'Dispatched',
        CodCase::STAGE_OUT_FOR_DELIVERY => 'Out for delivery',
        CodCase::STAGE_DELIVERED => 'Delivered',
        CodCase::STAGE_RETURNED => 'Returned',
        CodCase::STAGE_CANCELLED => 'Cancelled',
    ];

    /**
     * Translated label for one pipeline stage, reusing the reports
     * status keys so the board, the queue and the flash messages all
     * show the same trilingual wording.
     */
    public static function stageLabel(string $stage): string
    {
        return trans('marketplace::reports.status_'.$stage);
    }

    /**
     * Translated labels for every pipeline stage.
     */
    public static function stageLabels(): array
    {
        $labels = [];

        foreach (CodCase::STAGES as $stage) {
            $labels[$stage] = self::stageLabel($stage);
        }

        return $labels;
    }

    /**
     * Stages a case may move to from its current stage.
     */
    public const ALLOWED_TRANSITIONS = [
        CodCase::STAGE_NEW => [CodCase::STAGE_CALLING, CodCase::STAGE_CONFIRMED, CodCase::STAGE_CANCELLED],
        CodCase::STAGE_CALLING => [CodCase::STAGE_CONFIRMED, CodCase::STAGE_CANCELLED, CodCase::STAGE_NEW],
        CodCase::STAGE_CONFIRMED => [CodCase::STAGE_READY_TO_SHIP, CodCase::STAGE_CANCELLED],
        CodCase::STAGE_READY_TO_SHIP => [CodCase::STAGE_DISPATCHED, CodCase::STAGE_CANCELLED],
        CodCase::STAGE_DISPATCHED => [CodCase::STAGE_OUT_FOR_DELIVERY, CodCase::STAGE_DELIVERED, CodCase::STAGE_RETURNED, CodCase::STAGE_CANCELLED],
        CodCase::STAGE_OUT_FOR_DELIVERY => [CodCase::STAGE_DELIVERED, CodCase::STAGE_RETURNED, CodCase::STAGE_CANCELLED],
        CodCase::STAGE_DELIVERED => [CodCase::STAGE_RETURNED],
        CodCase::STAGE_RETURNED => [],
        CodCase::STAGE_CANCELLED => [],
    ];

    /**
     * Bagisto order status for every pipeline stage.
     */
    public const ORDER_STATUS_MAP = [
        CodCase::STAGE_NEW => Order::STATUS_PENDING,
        CodCase::STAGE_CALLING => Order::STATUS_PENDING,
        CodCase::STAGE_CONFIRMED => Order::STATUS_PROCESSING,
        CodCase::STAGE_READY_TO_SHIP => Order::STATUS_PROCESSING,
        CodCase::STAGE_DISPATCHED => Order::STATUS_PROCESSING,
        CodCase::STAGE_OUT_FOR_DELIVERY => Order::STATUS_PROCESSING,
        CodCase::STAGE_DELIVERED => Order::STATUS_COMPLETED,
        CodCase::STAGE_RETURNED => Order::STATUS_CLOSED,
        CodCase::STAGE_CANCELLED => Order::STATUS_CANCELED,
    ];

    /**
     * Maximum no-answer attempts before the auto-cancel rule fires.
     */
    public static function maxNoAnswers(): int
    {
        return (int) (core()->getConfigData('sales.marketplace.operations.cod_max_no_answers') ?? 3);
    }

    /**
     * Whether the no-answer auto-cancel rule is enabled.
     */
    public static function autoCancelEnabled(): bool
    {
        $value = core()->getConfigData('sales.marketplace.operations.cod_auto_cancel');

        return $value === null ? true : (bool) $value;
    }

    /**
     * Whether a confirmed call jumps straight to ready-to-ship.
     */
    public static function confirmAdvancesToReady(): bool
    {
        $value = core()->getConfigData('sales.marketplace.operations.cod_confirm_advances_to_ready');

        return $value === null ? true : (bool) $value;
    }

    /**
     * Create (or return) the CRM case for a COD order.
     */
    public static function createCaseForOrder(Order $order): CodCase
    {
        $existing = app(CodCaseRepository::class)->findOneWhere(['order_id' => $order->id]);

        if ($existing) {
            return $existing;
        }

        $firstItem = $order->items->first();

        $address = $order->shipping_address ?? $order->billing_address;

        return app(CodCaseRepository::class)->create([
            'order_id' => $order->id,
            'seller_id' => $firstItem?->seller_id,
            'status' => CodCase::STAGE_NEW,
            'confirmation_status' => CodCase::STAGE_NEW,
            'call_attempts' => 0,
            'cod_amount' => (float) $order->grand_total,
            'city' => $address?->city,
            'customer_phone' => $address?->phone ? trim((string) $address->phone) : null,
        ]);
    }

    /**
     * Prior cancelled or refused COD cases for a phone number.
     *
     * A refused order and a 3x no-answer auto-cancel both land in the
     * cancelled stage, so one query covers all three bad outcomes.
     */
    public static function priorBadCasesForPhone(string $phone, ?int $excludeCaseId = null): int
    {
        $query = CodCase::query()
            ->where('customer_phone', trim($phone))
            ->where(function ($query) {
                $query->where('status', CodCase::STAGE_CANCELLED)
                    ->orWhere('confirmation_status', CodCase::OUTCOME_REFUSED);
            });

        if ($excludeCaseId) {
            $query->where('id', '<>', $excludeCaseId);
        }

        return (int) $query->count();
    }

    /**
     * How many prior bad COD cases flag a phone as at risk.
     */
    public static function phoneRiskThreshold(): int
    {
        return 2;
    }

    /**
     * Remove the CRM case of an order (POS walk-in sales are not COD cases).
     */
    public static function removeCaseForOrder(int $orderId): void
    {
        $case = app(CodCaseRepository::class)->findOneWhere(['order_id' => $orderId]);

        if ($case) {
            app(CodCaseRepository::class)->delete($case->id);
        }
    }

    /**
     * Move a case to a new pipeline stage.
     *
     * One status change writes the pipeline stage, a tracking event on
     * the shipment when there is one, and the cash movement when the
     * order is delivered. The COD completion gate lives here: a case
     * cannot become delivered unless its COD cash is recorded as
     * collected, either already on the shipment or through the
     * cash_collected option of this call.
     */
    public static function transition(CodCase $case, string $toStage, ?int $agentId = null, ?string $note = null, array $options = []): CodCase
    {
        if (! in_array($toStage, CodCase::STAGES, true)) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.unknown_pipeline_stage_tostage', ['toStage' => $toStage]));
        }

        $case = app(CodCaseRepository::class)->find($case->id);

        if ($case->status === $toStage) {
            return $case;
        }

        $allowed = self::ALLOWED_TRANSITIONS[$case->status] ?? [];

        if (! in_array($toStage, $allowed, true)) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.cannot_move_a_case', ['status' => $case->status, 'toStage' => $toStage]));
        }

        $shipment = app(ShipmentRepository::class)->findOneWhere(['order_id' => $case->order_id]);

        if ($toStage === CodCase::STAGE_DELIVERED) {
            static::enforceDeliveryGate($case, $shipment, $agentId, $options);
        }

        app(CodCaseRepository::class)->update([
            'status' => $toStage,
            'confirmation_status' => $toStage,
        ], $case->id);

        $case = app(CodCaseRepository::class)->find($case->id);

        if ($shipment) {
            static::recordTrackingEvent($shipment, $toStage, $note);

            $shipmentUpdates = ['status' => $toStage];

            if ($toStage === CodCase::STAGE_DISPATCHED) {
                $shipmentUpdates['dispatched_at'] = now();
            }

            if ($toStage === CodCase::STAGE_DELIVERED) {
                $shipmentUpdates['delivered_at'] = now();
            }

            app(ShipmentRepository::class)->update($shipmentUpdates, $shipment->id);
        }

        static::syncOrderStatus($case, $toStage);

        return $case;
    }

    /**
     * Record a confirmation-call outcome on a case.
     *
     * Applies the admin auto-rules: a confirmed call advances the case
     * (to ready-to-ship when the setting is on), repeated no-answers
     * auto-cancel the case, a refusal cancels it.
     */
    public static function recordCallOutcome(CodCase $case, string $outcome, ?int $agentId = null, ?string $note = null, ?string $nextCallAt = null): CodCase
    {
        if (! in_array($outcome, CodCase::OUTCOMES, true)) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.unknown_call_outcome_outcome', ['outcome' => $outcome]));
        }

        $case = app(CodCaseRepository::class)->find($case->id);

        app(CallLogRepository::class)->create([
            'cod_case_id' => $case->id,
            'agent_id' => $agentId,
            'outcome' => $outcome,
            'note' => $note,
            'called_at' => now(),
            'next_call_at' => $nextCallAt,
        ]);

        $attempts = $case->call_attempts + 1;

        app(CodCaseRepository::class)->update([
            'call_attempts' => $attempts,
            'last_called_at' => now(),
            'next_call_at' => $nextCallAt,
            'call_notes' => $note ? trim(($case->call_notes ? $case->call_notes."\n" : '').$note) : $case->call_notes,
        ], $case->id);

        $case = app(CodCaseRepository::class)->find($case->id);

        if ($outcome === CodCase::OUTCOME_CONFIRMED) {
            if ($case->status === CodCase::STAGE_NEW || $case->status === CodCase::STAGE_CALLING) {
                $case = static::transition($case, CodCase::STAGE_CONFIRMED, $agentId, trans('marketplace::operations.crm_notes.confirmed_by_phone'));

                if (static::confirmAdvancesToReady()) {
                    $case = static::transition($case, CodCase::STAGE_READY_TO_SHIP, $agentId);
                }

                return $case;
            }

            return $case;
        }

        if ($outcome === CodCase::OUTCOME_REFUSED) {
            return static::transition($case, CodCase::STAGE_CANCELLED, $agentId, trans('marketplace::operations.crm_notes.customer_refused'));
        }

        if ($outcome === CodCase::OUTCOME_NO_ANSWER && static::autoCancelEnabled() && $attempts >= static::maxNoAnswers()) {
            return static::transition($case, CodCase::STAGE_CANCELLED, $agentId, trans('marketplace::operations.crm_notes.auto_cancelled_after', ['attempts' => $attempts]));
        }

        if ($case->status === CodCase::STAGE_NEW) {
            return static::transition($case, CodCase::STAGE_CALLING, $agentId);
        }

        return $case;
    }

    /**
     * Append a tracking event to a shipment timeline.
     */
    public static function recordTrackingEvent(Shipment $shipment, string $status, ?string $note = null, ?string $location = null): void
    {
        app(TrackingEventRepository::class)->create([
            'shipment_id' => $shipment->id,
            'status' => $status,
            'note' => $note,
            'location' => $location,
        ]);
    }

    /**
     * COD completion gate: delivery requires recorded COD cash.
     */
    protected static function enforceDeliveryGate(CodCase $case, ?Shipment $shipment, ?int $agentId, array $options): void
    {
        if ($shipment) {
            $collected = app(CashMovementRepository::class)->findOneWhere([
                'shipment_id' => $shipment->id,
                'type' => CashMovement::TYPE_COLLECTED,
                'status' => CashMovement::STATUS_ACCEPTED,
            ]);

            if ($collected) {
                return;
            }
        }

        $cashCollected = (float) ($options['cash_collected'] ?? 0);

        if ($cashCollected <= 0) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.cod_cash_must_be'));
        }

        CashLedger::recordCollection(
            $shipment,
            $cashCollected,
            $shipment?->driver_id ?? $options['driver_id'] ?? null,
            $agentId
        );
    }

    /**
     * Keep the Bagisto order status in step with the pipeline stage.
     */
    protected static function syncOrderStatus(CodCase $case, string $stage): void
    {
        $order = app(OrderRepository::class)->find($case->order_id);

        if (! $order) {
            return;
        }

        $target = self::ORDER_STATUS_MAP[$stage] ?? null;

        if (! $target || $order->status === $target) {
            return;
        }

        if ($stage === CodCase::STAGE_CANCELLED && $order->status !== Order::STATUS_CANCELED) {
            app(OrderRepository::class)->cancel($order);

            return;
        }

        app(OrderRepository::class)->updateOrderStatus($order, $target);
    }
}
