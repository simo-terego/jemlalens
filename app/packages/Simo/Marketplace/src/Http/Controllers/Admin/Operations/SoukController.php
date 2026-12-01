<?php

namespace Simo\Marketplace\Http\Controllers\Admin\Operations;

use Illuminate\Http\Request;
use Simo\Marketplace\Repositories\SoukTaskRepository;
use Simo\Marketplace\Support\Operations\SoukService;
use Webkul\Admin\Http\Controllers\Controller;

class SoukController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected SoukTaskRepository $soukTaskRepository
    ) {}

    /**
     * Show the souk sourcing board.
     */
    public function index()
    {
        $tasks = $this->soukTaskRepository->all()->sortByDesc('created_at');

        return view('marketplace::admin.operations.souk.index', [
            'tasks' => $tasks,
        ]);
    }

    /**
     * Show one sourcing task with its lines and payments.
     */
    public function show(int $id)
    {
        $task = $this->soukTaskRepository->findOrFail($id);

        return view('marketplace::admin.operations.souk.show', [
            'task' => $task,
        ]);
    }

    /**
     * Claim a task as the souk buyer.
     */
    public function claim(int $id)
    {
        $task = $this->soukTaskRepository->findOrFail($id);

        try {
            SoukService::claim($task, (int) auth()->guard('admin')->id());
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', trans('marketplace::souk.claimed_success'));
    }

    /**
     * Record the price paid in the souk.
     */
    public function recordPrice(Request $request, int $id)
    {
        $task = $this->soukTaskRepository->findOrFail($id);

        $data = $request->validate([
            'price_paid' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'market' => 'nullable|string|max:255',
        ]);

        try {
            SoukService::recordPrice($task, (float) $data['price_paid'], (int) $data['quantity'], $data['market'] ?? null, (int) auth()->guard('admin')->id());
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', trans('marketplace::souk.price_recorded_success'));
    }

    /**
     * Warehouse verification: accept or refuse the goods.
     */
    public function verify(Request $request, int $id)
    {
        $task = $this->soukTaskRepository->findOrFail($id);

        $data = $request->validate([
            'accept' => 'required|boolean',
            'reason' => 'nullable|string|max:1000',
        ]);

        try {
            SoukService::verify($task, (int) auth()->guard('admin')->id(), (bool) $data['accept'], $data['reason'] ?? null);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', $data['accept'] ? trans('marketplace::souk.verified_success') : trans('marketplace::souk.refused_success'));
    }

    /**
     * Record the cash payment to the souk buyer.
     */
    public function recordPayment(Request $request, int $id)
    {
        $task = $this->soukTaskRepository->findOrFail($id);

        $data = $request->validate([
            'amount' => 'required|numeric|min:0',
            'method' => 'nullable|string|max:24',
            'note' => 'nullable|string|max:1000',
        ]);

        try {
            SoukService::recordPayment(
                $task,
                (float) $data['amount'],
                (int) ($task->claimed_by ?? auth()->guard('admin')->id()),
                (int) auth()->guard('admin')->id(),
                $data['method'] ?? 'cash',
                $data['note'] ?? null
            );
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', trans('marketplace::souk.payment_recorded_success'));
    }

    /**
     * Cancel a task.
     */
    public function cancel(int $id)
    {
        $task = $this->soukTaskRepository->findOrFail($id);

        try {
            SoukService::cancel($task);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', trans('marketplace::souk.cancelled_success'));
    }
}
