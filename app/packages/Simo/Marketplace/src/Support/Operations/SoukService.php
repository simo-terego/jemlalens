<?php

namespace Simo\Marketplace\Support\Operations;

use Illuminate\Support\Facades\DB;
use Simo\Marketplace\Models\SoukTask;
use Simo\Marketplace\Repositories\SoukPaymentRepository;
use Simo\Marketplace\Repositories\SoukProductSourcingRepository;
use Simo\Marketplace\Repositories\SoukTaskRepository;

/**
 * Souk sourcing board: when a product hits zero stock a sourcing task
 * is created, a souk buyer claims it, records the price paid in the
 * real souk, the warehouse verifies the goods, and the payment to the
 * buyer is recorded. Cash settlement only — the buyer is paid in cash.
 */
class SoukService
{
    /**
     * Create a sourcing task for every active product at zero stock
     * that has no open task yet.
     */
    public static function checkZeroStock(): int
    {
        $zeroStock = DB::table('products')
            ->join('product_flat', function ($join) {
                $join->on('product_flat.product_id', '=', 'products.id')
                    ->where('product_flat.locale', 'en')
                    ->where('product_flat.status', 1);
            })
            ->leftJoin('product_inventories', 'product_inventories.product_id', '=', 'products.id')
            ->groupBy('products.id', 'products.sku', 'product_flat.name')
            ->selectRaw('products.id as product_id, products.sku as sku, product_flat.name as name, COALESCE(SUM(product_inventories.qty), 0) as qty')
            ->havingRaw('COALESCE(SUM(product_inventories.qty), 0) <= 0')
            ->get();

        $created = 0;

        foreach ($zeroStock as $row) {
            $existing = null;

            foreach (SoukTask::OPEN_STATUSES as $status) {
                $existing = app(SoukTaskRepository::class)->findOneWhere([
                    'product_id' => $row->product_id,
                    'status' => $status,
                ]);

                if ($existing) {
                    break;
                }
            }

            if ($existing) {
                continue;
            }

            app(SoukTaskRepository::class)->create([
                'product_id' => $row->product_id,
                'sku' => $row->sku,
                'product_name' => (string) ($row->name ?? $row->sku ?? ('Product #'.$row->product_id)),
                'quantity_needed' => 1,
                'status' => SoukTask::STATUS_OPEN,
            ]);

            $created++;
        }

        return $created;
    }

    /**
     * A souk buyer claims an open task.
     */
    public static function claim(SoukTask $task, int $adminId): SoukTask
    {
        $task = app(SoukTaskRepository::class)->find($task->id);

        if ($task->status !== SoukTask::STATUS_OPEN) {
            throw new \InvalidArgumentException('Only an open task can be claimed.');
        }

        app(SoukTaskRepository::class)->update([
            'status' => SoukTask::STATUS_CLAIMED,
            'claimed_by' => $adminId,
            'claimed_at' => now(),
        ], $task->id);

        return app(SoukTaskRepository::class)->find($task->id);
    }

    /**
     * Record the price paid in the souk and the quantity bought.
     */
    public static function recordPrice(SoukTask $task, float $pricePaid, int $quantity, ?string $market, int $adminId): SoukTask
    {
        $task = app(SoukTaskRepository::class)->find($task->id);

        if (! in_array($task->status, [SoukTask::STATUS_CLAIMED, SoukTask::STATUS_OPEN], true)) {
            throw new \InvalidArgumentException('Only a claimed task can record a price.');
        }

        app(SoukProductSourcingRepository::class)->create([
            'souk_task_id' => $task->id,
            'product_id' => $task->product_id,
            'quantity' => $quantity,
            'price_paid' => $pricePaid,
            'market' => $market,
            'bought_by' => $adminId,
            'bought_at' => now(),
        ]);

        app(SoukTaskRepository::class)->update([
            'status' => SoukTask::STATUS_PRICE_RECORDED,
            'price_paid' => $pricePaid,
            'source_market' => $market,
            'claimed_by' => $task->claimed_by ?? $adminId,
        ], $task->id);

        return app(SoukTaskRepository::class)->find($task->id);
    }

    /**
     * Warehouse verification: accept the goods or refuse with a reason.
     */
    public static function verify(SoukTask $task, int $adminId, bool $accept, ?string $reason = null): SoukTask
    {
        $task = app(SoukTaskRepository::class)->find($task->id);

        if ($task->status !== SoukTask::STATUS_PRICE_RECORDED) {
            throw new \InvalidArgumentException('Only a task with a recorded price can be verified.');
        }

        if (! $accept && empty($reason)) {
            throw new \InvalidArgumentException('A refusal needs a reason.');
        }

        app(SoukTaskRepository::class)->update([
            'status' => $accept ? SoukTask::STATUS_VERIFIED : SoukTask::STATUS_REFUSED,
            'verified_by' => $adminId,
            'verified_at' => now(),
            'refuse_reason' => $accept ? null : $reason,
        ], $task->id);

        return app(SoukTaskRepository::class)->find($task->id);
    }

    /**
     * Record the cash payment to the souk buyer for a verified task.
     */
    public static function recordPayment(SoukTask $task, float $amount, int $paidTo, int $paidBy, string $method = 'cash', ?string $note = null): SoukTask
    {
        $task = app(SoukTaskRepository::class)->find($task->id);

        if ($task->status !== SoukTask::STATUS_VERIFIED) {
            throw new \InvalidArgumentException('Only a verified task can be paid.');
        }

        app(SoukPaymentRepository::class)->create([
            'souk_task_id' => $task->id,
            'amount' => $amount,
            'paid_to' => $paidTo,
            'paid_by' => $paidBy,
            'method' => $method,
            'paid_at' => now(),
            'note' => $note,
        ]);

        app(SoukTaskRepository::class)->update(['status' => SoukTask::STATUS_PAID], $task->id);

        return app(SoukTaskRepository::class)->find($task->id);
    }

    /**
     * Cancel a task that is not finished yet.
     */
    public static function cancel(SoukTask $task): SoukTask
    {
        $task = app(SoukTaskRepository::class)->find($task->id);

        if (in_array($task->status, [SoukTask::STATUS_PAID, SoukTask::STATUS_CANCELLED], true)) {
            throw new \InvalidArgumentException('A paid or cancelled task cannot be cancelled.');
        }

        app(SoukTaskRepository::class)->update(['status' => SoukTask::STATUS_CANCELLED], $task->id);

        return app(SoukTaskRepository::class)->find($task->id);
    }

    /**
     * Flag open tasks older than the escalation delay as escalated.
     */
    public static function escalate(): int
    {
        $hours = (int) (core()->getConfigData('sales.marketplace.souk.escalation_hours') ?? 24);

        $cutoff = now()->subHours(max(1, $hours));

        $tasks = collect();

        foreach (SoukTask::OPEN_STATUSES as $status) {
            $tasks = $tasks->merge(app(SoukTaskRepository::class)->findWhere([
                ['status', '=', $status],
                ['escalated_at', '=', null],
            ]));
        }

        $count = 0;

        foreach ($tasks as $task) {
            if ($task->created_at >= $cutoff) {
                continue;
            }

            app(SoukTaskRepository::class)->update(['escalated_at' => now()], $task->id);

            $count++;
        }

        return $count;
    }
}
