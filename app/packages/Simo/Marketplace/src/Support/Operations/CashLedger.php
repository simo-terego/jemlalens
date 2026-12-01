<?php

namespace Simo\Marketplace\Support\Operations;

use Simo\Marketplace\Models\CashMovement;
use Simo\Marketplace\Models\Shipment;
use Simo\Marketplace\Repositories\CashMovementRepository;

class CashLedger
{
    /**
     * Cash a driver currently holds: collected minus handed over.
     */
    public static function cashInHand(int $driverId): float
    {
        $movements = app(CashMovementRepository::class)->findWhere([
            'driver_id' => $driverId,
            'status' => CashMovement::STATUS_ACCEPTED,
        ]);

        $collected = (float) $movements->where('type', CashMovement::TYPE_COLLECTED)->sum('amount');
        $handedOver = (float) $movements->where('type', CashMovement::TYPE_HANDED_OVER)->sum('amount');

        return max(0, $collected - $handedOver);
    }

    /**
     * Record COD cash collected by a driver at delivery.
     */
    public static function recordCollection(?Shipment $shipment, float $amount, ?int $driverId, ?int $recordedBy): CashMovement
    {
        return app(CashMovementRepository::class)->create([
            'shipment_id' => $shipment?->id,
            'driver_id' => $driverId,
            'type' => CashMovement::TYPE_COLLECTED,
            'amount' => $amount,
            'status' => CashMovement::STATUS_ACCEPTED,
            'requested_by' => $recordedBy,
            'decided_by' => $recordedBy,
            'audit_note' => 'COD cash collected at delivery.',
        ]);
    }

    /**
     * A driver (or the admin on their behalf) requests a cash handover.
     */
    public static function requestHandover(int $driverId, float $amount, int $requestedBy, ?string $note = null): CashMovement
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.handover_amount_must_be'));
        }

        if ($amount > static::cashInHand($driverId)) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.handover_amount_is_greater'));
        }

        return app(CashMovementRepository::class)->create([
            'driver_id' => $driverId,
            'type' => CashMovement::TYPE_HANDED_OVER,
            'amount' => $amount,
            'status' => CashMovement::STATUS_PENDING,
            'requested_by' => $requestedBy,
            'audit_note' => $note,
        ]);
    }

    /**
     * Accept or reject a pending handover request.
     */
    public static function decideHandover(int $movementId, bool $accept, int $decidedBy, ?string $note = null): CashMovement
    {
        $movement = app(CashMovementRepository::class)->findOrFail($movementId);

        if ($movement->status !== CashMovement::STATUS_PENDING) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.only_a_pending_handover'));
        }

        if ($movement->type !== CashMovement::TYPE_HANDED_OVER) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.only_a_handover_request'));
        }

        if ($accept && $movement->driver_id && $movement->amount > static::cashInHand($movement->driver_id)) {
            throw new \InvalidArgumentException(trans('marketplace::operations.errors.the_driver_no_longer'));
        }

        app(CashMovementRepository::class)->update([
            'status' => $accept ? CashMovement::STATUS_ACCEPTED : CashMovement::STATUS_REJECTED,
            'decided_by' => $decidedBy,
            'audit_note' => $note ? trim(($movement->audit_note ? $movement->audit_note."\n" : '').$note) : $movement->audit_note,
        ], $movement->id);

        return app(CashMovementRepository::class)->find($movement->id);
    }
}
