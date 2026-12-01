<?php

namespace Simo\Marketplace\Http\Controllers\Admin\Operations;

use Illuminate\Http\Request;
use Simo\Marketplace\Models\CodCase;
use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Repositories\CodCaseRepository;
use Simo\Marketplace\Repositories\CourierRepository;
use Simo\Marketplace\Repositories\ShipmentRepository;
use Simo\Marketplace\Support\Operations\CodPipeline;
use Simo\Marketplace\Support\Operations\Dispatch;
use Webkul\Admin\Http\Controllers\Controller;

class DispatchController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected CodCaseRepository $codCaseRepository,
        protected CourierRepository $courierRepository,
        protected ShipmentRepository $shipmentRepository
    ) {}

    /**
     * Dispatch board: ready-to-ship pool plus couriers and drivers.
     */
    public function board()
    {
        $cases = $this->codCaseRepository->findWhere([
            'status' => CodCase::STAGE_READY_TO_SHIP,
        ])->sortBy('created_at');

        $couriers = $this->courierRepository->findWhere([
            'type' => Courier::TYPE_EXTERNAL,
            'is_active' => true,
        ]);

        $drivers = $this->courierRepository->findWhere([
            'type' => Courier::TYPE_DRIVER,
            'is_active' => true,
        ]);

        return view('marketplace::admin.operations.dispatch.board', [
            'cases' => $cases,
            'couriers' => $couriers,
            'drivers' => $drivers,
        ]);
    }

    /**
     * Assign one or many ready-to-ship cases to a courier or driver.
     */
    public function assign(Request $request)
    {
        $data = $request->validate([
            'case_ids' => 'required|array|min:1',
            'case_ids.*' => 'integer',
            'courier_id' => 'nullable|integer',
            'driver_id' => 'nullable|integer',
        ]);

        if (empty($data['courier_id']) && empty($data['driver_id'])) {
            return redirect()->route('admin.marketplace.operations.dispatch.board')
                ->with('error', trans('marketplace::operations.dispatch_flash.choose_a_courier_or'));
        }

        if (! empty($data['courier_id']) && ! empty($data['driver_id'])) {
            return redirect()->route('admin.marketplace.operations.dispatch.board')
                ->with('error', trans('marketplace::operations.dispatch_flash.choose_either_a_courier'));
        }

        $courier = ! empty($data['courier_id'])
            ? $this->courierRepository->findOrFail($data['courier_id'])
            : null;

        $driver = ! empty($data['driver_id'])
            ? $this->courierRepository->findOrFail($data['driver_id'])
            : null;

        $dispatched = 0;
        $errors = [];

        foreach ($data['case_ids'] as $caseId) {
            $case = $this->codCaseRepository->find($caseId);

            if (! $case) {
                continue;
            }

            try {
                Dispatch::dispatchCase($case, $courier, $driver, auth('admin')->id());

                $dispatched++;
            } catch (\InvalidArgumentException $e) {
                $errors[] = 'Order #'.$case->order?->increment_id.': '.$e->getMessage();
            }
        }

        if ($dispatched === 0) {
            return redirect()->route('admin.marketplace.operations.dispatch.board')
                ->with('error', implode(' ', $errors) ?: trans('marketplace::operations.dispatch_flash.nothing_was_dispatched'));
        }

        return redirect()->route('admin.marketplace.operations.dispatch.board')
            ->with('success', trans('marketplace::operations.dispatch_flash.dispatched_order_s_dispatched', ['dispatched' => $dispatched, 'value' => ($errors ? ' '.implode(' ', $errors) : '')]));
    }

    /**
     * List all shipments.
     */
    public function shipments()
    {
        $shipments = $this->shipmentRepository->all()->sortByDesc('id');

        return view('marketplace::admin.operations.dispatch.shipments', [
            'shipments' => $shipments,
        ]);
    }

    /**
     * Shipment view with its tracking timeline.
     */
    public function show(int $id)
    {
        $shipment = $this->shipmentRepository->findOrFail($id);

        return view('marketplace::admin.operations.dispatch.show', [
            'shipment' => $shipment,
            'order' => $shipment->order,
            'case' => $this->codCaseRepository->findOneWhere(['order_id' => $shipment->order_id]),
            'stages' => CodPipeline::stageLabels(),
        ]);
    }

    /**
     * Advance a shipment: out for delivery, delivered (POD + cash) or returned.
     */
    public function advance(Request $request, int $id)
    {
        $data = $request->validate([
            'stage' => 'required|in:out_for_delivery,delivered,returned',
            'cash_collected' => 'nullable|numeric|min:0',
            'note' => 'nullable|string|max:1000',
        ]);

        $shipment = $this->shipmentRepository->findOrFail($id);

        try {
            Dispatch::advanceShipment(
                $shipment,
                $data['stage'],
                auth('admin')->id(),
                [
                    'note' => $data['note'] ?? null,
                    'cash_collected' => $data['cash_collected'] ?? 0,
                ]
            );
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('admin.marketplace.operations.dispatch.show', $id)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.marketplace.operations.dispatch.show', $id)
            ->with('success', trans('marketplace::operations.dispatch_flash.shipment_moved_to_stage', ['stage' => CodPipeline::stageLabel($data['stage'])]));
    }

    /**
     * Set the tracking number of a shipment manually.
     */
    public function setTracking(Request $request, int $id)
    {
        $data = $request->validate([
            'tracking_number' => 'required|string|max:255',
        ]);

        $shipment = $this->shipmentRepository->findOrFail($id);

        Dispatch::setTracking($shipment, $data['tracking_number']);

        return redirect()->route('admin.marketplace.operations.dispatch.show', $id)
            ->with('success', trans('marketplace::operations.dispatch_flash.tracking_number_saved'));
    }

    /**
     * Printable shipping label.
     */
    public function label(int $id)
    {
        $shipment = $this->shipmentRepository->findOrFail($id);

        return view('marketplace::admin.operations.dispatch.label', [
            'shipment' => $shipment,
            'order' => $shipment->order,
        ]);
    }
}
