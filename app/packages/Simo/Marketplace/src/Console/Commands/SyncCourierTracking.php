<?php

namespace Simo\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Simo\Marketplace\Couriers\CourierAdapterFactory;
use Simo\Marketplace\Models\Shipment;
use Simo\Marketplace\Repositories\ShipmentRepository;
use Simo\Marketplace\Repositories\TrackingEventRepository;
use Simo\Marketplace\Support\Operations\Dispatch;
use Simo\Marketplace\Support\WhatsApp\WhatsAppService;

/**
 * Sync tracking states for in-flight shipments from their couriers.
 *
 * Vitis allows 1000 requests/hour, so each run is capped at 200
 * shipments (400/hour at the 30-minute schedule) and never loops
 * tightly. On a status change a tracking event is recorded, the
 * shipment advances, and the customer is notified on WhatsApp only
 * when a real WhatsApp provider is configured.
 */
class SyncCourierTracking extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:couriers:sync-tracking {--limit=200 : Max shipments to check in one run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync tracking statuses for in-flight marketplace shipments from their couriers.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $limit = max(1, min(200, (int) $this->option('limit')));

        $shipments = app(ShipmentRepository::class)->findWhere([
            ['status', '=', Shipment::STATUS_DISPATCHED],
        ], ['*'])->merge(app(ShipmentRepository::class)->findWhere([
            ['status', '=', Shipment::STATUS_OUT_FOR_DELIVERY],
        ], ['*']))
            ->filter(fn ($shipment) => $shipment->tracking_number && $shipment->courier_id)
            ->take($limit);

        $checked = 0;
        $changed = 0;

        foreach ($shipments as $shipment) {
            $courier = $shipment->courier;

            if (! $courier || ! $courier->is_active) {
                continue;
            }

            try {
                $result = CourierAdapterFactory::make($courier->code)->trackParcel($shipment->tracking_number, $courier);
            } catch (\Throwable $e) {
                Log::warning('Marketplace: tracking sync failed for a shipment.', [
                    'shipment_id' => $shipment->id,
                    'courier' => $courier->code,
                    'error' => $e->getMessage(),
                ]);

                continue;
            }

            $checked++;

            $newStatus = (string) ($result['status'] ?? '');

            if ($newStatus === '' || $newStatus === $shipment->status) {
                continue;
            }

            foreach ($result['events'] ?? [] as $event) {
                app(TrackingEventRepository::class)->create([
                    'shipment_id' => $shipment->id,
                    'status' => $event['status'] ?? $newStatus,
                    'note' => $event['note'] ?? null,
                    'location' => $event['location'] ?? null,
                ]);
            }

            try {
                Dispatch::advanceShipment($shipment, $newStatus);
            } catch (\Throwable $e) {
                Log::warning('Marketplace: tracking sync could not advance the case.', [
                    'shipment_id' => $shipment->id,
                    'to_status' => $newStatus,
                    'error' => $e->getMessage(),
                ]);

                app(ShipmentRepository::class)->update(['status' => $newStatus], $shipment->id);
            }

            WhatsAppService::sendTrackingUpdate(app(ShipmentRepository::class)->find($shipment->id), $newStatus);

            $changed++;
        }

        $this->info("Checked {$checked} shipments, {$changed} status changes.");

        return self::SUCCESS;
    }
}
