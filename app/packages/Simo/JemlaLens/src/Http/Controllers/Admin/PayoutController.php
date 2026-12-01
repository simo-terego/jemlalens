<?php

namespace Simo\JemlaLens\Http\Controllers\Admin;

use Illuminate\Support\Facades\Schema;
use Simo\JemlaLens\Models\GuaranteedOrder;
use Webkul\Admin\Http\Controllers\Controller;

class PayoutController extends Controller
{
    /**
     * Supplier payouts (versement) board.
     *
     * There is no separate payouts table in the JemlaLens schema: the
     * versement IS the guaranteed order reaching `paid`. What the supplier
     * is owed on an order is the goods value (`qty × unit_price`) — the
     * 20 MAD handling fee belongs to JemlaLens, not the supplier.
     *
     * - "To pay": delivered orders (goods received, supplier not yet paid).
     * - "Paid": orders in `paid` status, with their `paid_at` stamp.
     *
     * Renders empty states when the table does not exist yet (migrations
     * not run) or holds no rows — Stage E seeds it later.
     */
    public function index()
    {
        $toPay = collect();
        $paid = collect();

        if (Schema::hasTable('guaranteed_orders')) {
            $toPay = GuaranteedOrder::query()->with('supplier')
                ->where('status', GuaranteedOrder::STATUS_DELIVERED)
                ->latest()
                ->get();

            $paid = GuaranteedOrder::query()->with('supplier')
                ->where('status', GuaranteedOrder::STATUS_PAID)
                ->latest()
                ->get();
        }

        return view('jemlalens::admin.payouts.index', [
            'toPay' => $toPay,
            'paid' => $paid,
            'totalOwed' => $toPay->sum(fn ($order) => $order->qty * $order->unit_price),
            'totalPaid' => $paid->sum(fn ($order) => $order->qty * $order->unit_price),
        ]);
    }

    /**
     * Mark a delivered order as paid to the supplier (versement).
     *
     * Only a delivered order can be paid: the supplier is never paid
     * before the buyer receives the goods.
     */
    public function pay(int $id)
    {
        if (! Schema::hasTable('guaranteed_orders')) {
            return redirect()->route('admin.jemlalens.payouts.index')
                ->with('error', trans('jemlalens::app.admin.common.not_available'));
        }

        $order = GuaranteedOrder::query()->findOrFail($id);

        if ($order->status !== GuaranteedOrder::STATUS_DELIVERED) {
            return redirect()->route('admin.jemlalens.payouts.index')
                ->with('error', trans('jemlalens::app.admin.payouts.not_delivered'));
        }

        $order->update([
            'status' => GuaranteedOrder::STATUS_PAID,
            'paid_at' => now(),
        ]);

        return redirect()->route('admin.jemlalens.payouts.index')
            ->with('success', trans('jemlalens::app.admin.payouts.paid_success'));
    }
}
