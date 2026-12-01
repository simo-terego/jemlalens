<?php

namespace Simo\Marketplace\Http\Controllers\Admin\Operations;

use Simo\Marketplace\Models\CodCase;
use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Repositories\CashMovementRepository;
use Simo\Marketplace\Repositories\CodCaseRepository;
use Simo\Marketplace\Repositories\CourierRepository;
use Simo\Marketplace\Repositories\PosRegisterRepository;
use Simo\Marketplace\Support\Operations\CashLedger;
use Webkul\Admin\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected CodCaseRepository $codCaseRepository,
        protected CourierRepository $courierRepository,
        protected PosRegisterRepository $posRegisterRepository,
        protected CashMovementRepository $cashMovementRepository
    ) {}

    /**
     * Operations dashboard: COD stats, cash in hand, registers.
     */
    public function index()
    {
        $cases = $this->codCaseRepository->all();

        $byStage = $cases->groupBy('status')->map->count();

        $today = $cases->filter(fn ($case) => $case->created_at->isToday());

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

        $registers = $this->posRegisterRepository->all()->sortByDesc('id')->take(5);

        $pendingHandovers = $this->cashMovementRepository->findWhere([
            'type' => 'handed_over',
            'status' => 'pending',
        ]);

        return view('marketplace::admin.operations.dashboard', [
            'byStage' => $byStage,
            'todayCount' => $today->count(),
            'todayNew' => $today->where('status', CodCase::STAGE_NEW)->count(),
            'todayDelivered' => $today->where('status', CodCase::STAGE_DELIVERED)->count(),
            'totalCod' => (float) $cases->sum('cod_amount'),
            'cashInHand' => $cashInHand,
            'registers' => $registers,
            'pendingHandovers' => $pendingHandovers,
        ]);
    }
}
