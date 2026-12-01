<?php

namespace Simo\Marketplace\Http\Controllers\Admin\Operations;

use Illuminate\Http\Request;
use Simo\Marketplace\Models\CashMovement;
use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Repositories\CashMovementRepository;
use Simo\Marketplace\Repositories\CourierRepository;
use Simo\Marketplace\Support\Operations\CashLedger;
use Webkul\Admin\Http\Controllers\Controller;

class SettlementController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected CourierRepository $courierRepository,
        protected CashMovementRepository $cashMovementRepository
    ) {}

    /**
     * Cash settlement: cash in hand per driver, pending handovers, ledger.
     */
    public function index()
    {
        $drivers = $this->courierRepository->findWhere([
            'type' => Courier::TYPE_DRIVER,
            'is_active' => true,
        ]);

        $cashInHand = [];

        foreach ($drivers as $driver) {
            $cashInHand[] = [
                'driver' => $driver,
                'amount' => CashLedger::cashInHand($driver->id),
            ];
        }

        $pending = $this->cashMovementRepository->findWhere([
            'type' => CashMovement::TYPE_HANDED_OVER,
            'status' => CashMovement::STATUS_PENDING,
        ])->sortByDesc('id');

        $ledger = $this->cashMovementRepository->orderBy('id', 'desc')->limit(50);

        return view('marketplace::admin.operations.settlement.index', [
            'cashInHand' => $cashInHand,
            'pending' => $pending,
            'ledger' => $ledger,
        ]);
    }

    /**
     * Request a cash handover from a driver (admin acts on their behalf).
     */
    public function request(Request $request)
    {
        $data = $request->validate([
            'driver_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:1000',
        ]);

        try {
            CashLedger::requestHandover(
                $data['driver_id'],
                (float) $data['amount'],
                auth('admin')->id(),
                $data['note'] ?? null
            );
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('admin.marketplace.operations.settlement.index')
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.marketplace.operations.settlement.index')
            ->with('success', trans('marketplace::operations.settlement_flash.handover_requested'));
    }

    /**
     * Accept or reject a pending handover request.
     */
    public function decide(Request $request, int $id)
    {
        $data = $request->validate([
            'decision' => 'required|in:accept,reject',
            'note' => 'nullable|string|max:1000',
        ]);

        try {
            CashLedger::decideHandover(
                $id,
                $data['decision'] === 'accept',
                auth('admin')->id(),
                $data['note'] ?? null
            );
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('admin.marketplace.operations.settlement.index')
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.marketplace.operations.settlement.index')
            ->with('success', trans('marketplace::operations.settlement_flash.handover_value', ['value' => ($data['decision'] === 'accept' ? trans('marketplace::operations.settlement_flash.accepted') : trans('marketplace::operations.settlement_flash.rejected'))]));
    }
}
