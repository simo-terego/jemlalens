<?php

namespace Simo\JemlaLens\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Simo\JemlaLens\Models\GuaranteedOrder;
use Webkul\Admin\Http\Controllers\Controller;

class GuaranteedOrderController extends Controller
{
    /**
     * Guaranteed-order tracking board, optionally filtered by status.
     *
     * Renders an empty state when the table does not exist yet (migrations
     * not run) or holds no rows — Stage E seeds it later.
     */
    public function index(Request $request)
    {
        $filter = $request->query('status');

        $orders = collect();

        if (Schema::hasTable('guaranteed_orders')) {
            $query = GuaranteedOrder::query()->with(['supplier', 'offer'])->latest();

            if ($filter && in_array($filter, GuaranteedOrder::STATUSES, true)) {
                $query->where('status', $filter);
            }

            $orders = $query->get();
        }

        return view('jemlalens::admin.guaranteed-orders.index', [
            'orders' => $orders,
            'filter' => $filter,
            'statuses' => GuaranteedOrder::STATUSES,
        ]);
    }

    /**
     * Order detail with the status timeline.
     */
    public function show(int $id)
    {
        if (! Schema::hasTable('guaranteed_orders')) {
            return redirect()->route('admin.jemlalens.guaranteed_orders.index')
                ->with('error', trans('jemlalens::app.admin.common.not_available'));
        }

        $order = GuaranteedOrder::query()->with(['supplier', 'offer'])->findOrFail($id);

        return view('jemlalens::admin.guaranteed-orders.show', [
            'order' => $order,
            'statuses' => GuaranteedOrder::STATUSES,
        ]);
    }

    /**
     * Move an order forward in the timeline
     * pending → verified → shipped → delivered → paid.
     *
     * Backward moves are refused: a verified order cannot go back to
     * pending. Marking an order paid also stamps `paid_at` (versement).
     */
    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => ['required', Rule::in(GuaranteedOrder::STATUSES)],
        ]);

        if (! Schema::hasTable('guaranteed_orders')) {
            return redirect()->route('admin.jemlalens.guaranteed_orders.index')
                ->with('error', trans('jemlalens::app.admin.common.not_available'));
        }

        $order = GuaranteedOrder::query()->findOrFail($id);

        $target = $request->input('status');

        $targetIndex = array_search($target, GuaranteedOrder::STATUSES, true);

        if ($targetIndex <= $order->statusIndex()) {
            return redirect()->back()
                ->with('error', trans('jemlalens::app.admin.guaranteed_orders.invalid_transition'));
        }

        $data = ['status' => $target];

        if ($target === GuaranteedOrder::STATUS_PAID) {
            $data['paid_at'] = now();
        }

        $order->update($data);

        return redirect()->route('admin.jemlalens.guaranteed_orders.show', $order->id)
            ->with('success', trans('jemlalens::app.admin.guaranteed_orders.status_updated'));
    }

    /**
     * Save the courier and tracking number for an order.
     */
    public function updateTracking(Request $request, int $id)
    {
        $request->validate([
            'courier' => ['nullable', 'string', 'max:100'],
            'tracking_no' => ['nullable', 'string', 'max:100'],
        ]);

        if (! Schema::hasTable('guaranteed_orders')) {
            return redirect()->route('admin.jemlalens.guaranteed_orders.index')
                ->with('error', trans('jemlalens::app.admin.common.not_available'));
        }

        $order = GuaranteedOrder::query()->findOrFail($id);

        $order->update($request->only(['courier', 'tracking_no']));

        return redirect()->route('admin.jemlalens.guaranteed_orders.show', $order->id)
            ->with('success', trans('jemlalens::app.admin.guaranteed_orders.tracking_saved'));
    }
}
