<?php

namespace Simo\Marketplace\Support\Operations;

use Illuminate\Support\Collection;
use Simo\Marketplace\Models\CodCase;
use Simo\Marketplace\Repositories\CodAssignmentRuleRepository;
use Simo\Marketplace\Repositories\CodCaseRepository;
use Webkul\User\Models\Admin;

class AssignmentService
{
    /**
     * Stages that still need a confirmer's attention.
     */
    public const OPEN_STAGES = [
        CodCase::STAGE_NEW,
        CodCase::STAGE_CALLING,
    ];

    /**
     * Permission key that marks an admin as a confirmer.
     */
    public const CONFIRMER_PERMISSION = 'confirmer';

    /**
     * Permission key that marks an admin as a confirmation supervisor.
     */
    public const SUPERVISOR_PERMISSION = 'confirmation_supervisor';

    public function __construct(
        protected CodCaseRepository $caseRepository,
        protected CodAssignmentRuleRepository $ruleRepository
    ) {}

    /**
     * Admins who may receive cases: custom-role admins holding the
     * confirmer permission. When no confirmer exists yet (fresh install),
     * fall back to full-access admins so distribution still works.
     */
    public function eligibleConfirmers(): Collection
    {
        $admins = Admin::query()->with('role')->orderBy('id')->get();

        $confirmers = $admins->filter(function (Admin $admin) {
            return $admin->role
                && $admin->role->permission_type === 'custom'
                && in_array(static::CONFIRMER_PERMISSION, (array) $admin->role->permissions, true);
        });

        if ($confirmers->isNotEmpty()) {
            return $confirmers->values();
        }

        return $admins->filter(function (Admin $admin) {
            return $admin->role && $admin->role->permission_type === 'all';
        })->values();
    }

    /**
     * Open-case load per confirmer (cases in an open stage assigned to them).
     */
    public function openLoads(): array
    {
        return CodCase::query()
            ->whereIn('status', static::OPEN_STAGES)
            ->whereNotNull('assigned_to')
            ->selectRaw('assigned_to, COUNT(*) as total')
            ->groupBy('assigned_to')
            ->pluck('total', 'assigned_to')
            ->all();
    }

    /**
     * Assign one case to a confirmer and stamp the assignment time.
     */
    public function assign(int $caseId, int $adminId): ?CodCase
    {
        $case = $this->caseRepository->find($caseId);

        if (! $case) {
            return null;
        }

        $this->caseRepository->update([
            'assigned_to' => $adminId,
            'assigned_at' => now(),
        ], $caseId);

        return $this->caseRepository->find($caseId);
    }

    /**
     * Unassign one case.
     */
    public function unassign(int $caseId): ?CodCase
    {
        $case = $this->caseRepository->find($caseId);

        if (! $case) {
            return null;
        }

        $this->caseRepository->update([
            'assigned_to' => null,
            'assigned_at' => null,
        ], $caseId);

        return $this->caseRepository->find($caseId);
    }

    /**
     * One-click distribution: pending new cases, oldest first, handed out
     * round-robin to eligible confirmers. A rule that names a confirmer
     * caps that confirmer at its max_cases; rules without a confirmer
     * share the remaining pool. Returns the number of cases assigned.
     */
    public function distribute(?int $limit = null): int
    {
        $confirmers = $this->eligibleConfirmers();

        if ($confirmers->isEmpty()) {
            return 0;
        }

        $rules = $this->ruleRepository->activeOrdered();

        $caps = [];

        foreach ($confirmers as $confirmer) {
            $caps[(int) $confirmer->id] = null;
        }

        foreach ($rules as $rule) {
            if ($rule->confirmer_id && array_key_exists((int) $rule->confirmer_id, $caps)) {
                $caps[(int) $rule->confirmer_id] = $rule->max_cases;
            }
        }

        $loads = $this->openLoads();

        $pending = CodCase::query()
            ->where('status', CodCase::STAGE_NEW)
            ->whereNull('assigned_to')
            ->orderBy('id')
            ->when($limit, fn ($query) => $query->limit($limit))
            ->pluck('id');

        $assigned = 0;
        $pointer = 0;
        $ids = $confirmers->pluck('id')->map(fn ($id) => (int) $id)->all();
        $count = count($ids);

        foreach ($pending as $caseId) {
            $picked = null;

            for ($tried = 0; $tried < $count; $tried++) {
                $candidate = $ids[$pointer % $count];
                $pointer++;

                $cap = $caps[$candidate] ?? null;
                $load = $loads[$candidate] ?? 0;

                if ($cap !== null && $load >= $cap) {
                    continue;
                }

                $picked = $candidate;
                break;
            }

            if ($picked === null) {
                break;
            }

            $this->assign((int) $caseId, $picked);
            $loads[$picked] = ($loads[$picked] ?? 0) + 1;
            $assigned++;
        }

        return $assigned;
    }

    /**
     * Per-confirmer analytics, scoped to the cases assigned to them:
     * open cases, confirmed, delivered, cancelled and no-answer calls.
     */
    public function statsFor(int $adminId): array
    {
        $base = CodCase::query()->where('assigned_to', $adminId);

        $byStage = (clone $base)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $total = array_sum($byStage);
        $confirmed = ($byStage[CodCase::STAGE_CONFIRMED] ?? 0)
            + ($byStage[CodCase::STAGE_DELIVERED] ?? 0)
            + ($byStage[CodCase::STAGE_READY_TO_SHIP] ?? 0)
            + ($byStage[CodCase::STAGE_DISPATCHED] ?? 0)
            + ($byStage[CodCase::STAGE_OUT_FOR_DELIVERY] ?? 0);

        return [
            'total' => $total,
            'open' => ($byStage[CodCase::STAGE_NEW] ?? 0) + ($byStage[CodCase::STAGE_CALLING] ?? 0),
            'confirmed' => $confirmed,
            'delivered' => $byStage[CodCase::STAGE_DELIVERED] ?? 0,
            'cancelled' => $byStage[CodCase::STAGE_CANCELLED] ?? 0,
            'returned' => $byStage[CodCase::STAGE_RETURNED] ?? 0,
            'confirmation_rate' => $total > 0 ? round($confirmed / $total * 100, 1) : 0.0,
            'by_stage' => $byStage,
        ];
    }

    /**
     * Whether the signed-in admin may manage assignments (supervisor or
     * full-access admin).
     */
    public static function canManage(): bool
    {
        return bouncer()->hasPermission(static::SUPERVISOR_PERMISSION);
    }
}
