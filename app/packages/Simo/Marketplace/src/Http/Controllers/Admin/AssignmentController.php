<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Simo\Marketplace\Models\CodCase;
use Simo\Marketplace\Repositories\CodAssignmentRuleRepository;
use Simo\Marketplace\Repositories\CodCaseRepository;
use Simo\Marketplace\Support\Operations\AssignmentService;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\User\Models\Admin;

/**
 * Confirmer assignment: distribution rules (CRUD), one-click distribute,
 * manual and bulk assignment of pending COD cases, the confirmer's own
 * task list, and per-confirmer analytics.
 */
class AssignmentController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected CodAssignmentRuleRepository $ruleRepository,
        protected CodCaseRepository $caseRepository,
        protected AssignmentService $assignment
    ) {}

    /**
     * List the distribution rules, with the eligible confirmers.
     */
    public function rulesIndex()
    {
        $this->authorizeManage();

        $rules = $this->ruleRepository
            ->scopeQuery(fn ($query) => $query->with('confirmer')->orderBy('sort_order')->orderBy('id'))
            ->paginate(15);

        return view('marketplace::admin.assignment.rules.index', [
            'rules' => $rules,
            'confirmers' => $this->assignment->eligibleConfirmers(),
        ]);
    }

    /**
     * Show the rule creation form.
     */
    public function rulesCreate()
    {
        $this->authorizeManage();

        return view('marketplace::admin.assignment.rules.form', [
            'rule' => null,
            'confirmers' => $this->assignment->eligibleConfirmers(),
        ]);
    }

    /**
     * Store a new distribution rule.
     */
    public function rulesStore(Request $request)
    {
        $this->authorizeManage();

        $data = $this->validateRule($request);

        $this->ruleRepository->create($data);

        return redirect()->route('admin.marketplace.assignment.rules.index')
            ->with('success', trans('marketplace::assignment.flash.rule_created'));
    }

    /**
     * Show the rule edit form.
     */
    public function rulesEdit(int $id)
    {
        $this->authorizeManage();

        return view('marketplace::admin.assignment.rules.form', [
            'rule' => $this->ruleRepository->findOrFail($id),
            'confirmers' => $this->assignment->eligibleConfirmers(),
        ]);
    }

    /**
     * Update a distribution rule.
     */
    public function rulesUpdate(Request $request, int $id)
    {
        $this->authorizeManage();

        $data = $this->validateRule($request);

        $this->ruleRepository->update($data, $id);

        return redirect()->route('admin.marketplace.assignment.rules.index')
            ->with('success', trans('marketplace::assignment.flash.rule_updated'));
    }

    /**
     * Delete a distribution rule.
     */
    public function rulesDestroy(int $id)
    {
        $this->authorizeManage();

        $this->ruleRepository->delete($id);

        return redirect()->route('admin.marketplace.assignment.rules.index')
            ->with('success', trans('marketplace::assignment.flash.rule_deleted'));
    }

    /**
     * Validate rule input. An empty confirmer means round-robin.
     */
    protected function validateRule(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'confirmer_id' => 'nullable|integer|exists:admins,id',
            'max_cases' => 'nullable|integer|min:1|max:1000',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:1000',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    /**
     * One-click distribution of all pending new cases.
     */
    public function distribute()
    {
        $this->authorizeManage();

        $assigned = $this->assignment->distribute();

        return redirect()->route('admin.marketplace.assignment.rules.index')
            ->with('success', trans('marketplace::assignment.flash.distributed_count', ['count' => $assigned]));
    }

    /**
     * Pending cases awaiting assignment, oldest first, with the bulk
     * assignment form.
     */
    public function pending()
    {
        $this->authorizeManage();

        $cases = $this->caseRepository
            ->scopeQuery(fn ($query) => $query->with(['order', 'assignee'])
                ->where('status', CodCase::STAGE_NEW)
                ->whereNull('assigned_to')
                ->orderBy('id'))
            ->paginate(15);

        return view('marketplace::admin.assignment.pending', [
            'cases' => $cases,
            'confirmers' => $this->assignment->eligibleConfirmers(),
        ]);
    }

    /**
     * Assign one or several pending cases to a confirmer.
     */
    public function assign(Request $request)
    {
        $this->authorizeManage();

        $data = $request->validate([
            'case_ids' => 'required|array|min:1',
            'case_ids.*' => 'integer|exists:marketplace_cod_cases,id',
            'confirmer_id' => 'required|integer|exists:admins,id',
        ]);

        $count = 0;

        foreach ($data['case_ids'] as $caseId) {
            if ($this->assignment->assign((int) $caseId, (int) $data['confirmer_id'])) {
                $count++;
            }
        }

        return redirect()->route('admin.marketplace.assignment.pending')
            ->with('success', trans('marketplace::assignment.flash.assigned_count', ['count' => $count]));
    }

    /**
     * The signed-in confirmer's own tasks: open cases assigned to them.
     */
    public function myTasks()
    {
        $adminId = (int) auth('admin')->id();

        $cases = $this->caseRepository
            ->scopeQuery(fn ($query) => $query->with(['order'])
                ->where('assigned_to', $adminId)
                ->whereIn('status', AssignmentService::OPEN_STAGES)
                ->orderBy('id'))
            ->paginate(15);

        return view('marketplace::admin.assignment.my-tasks', [
            'cases' => $cases,
            'stats' => $this->assignment->statsFor($adminId),
        ]);
    }

    /**
     * Per-confirmer analytics, scoped to that confirmer's cases.
     */
    public function confirmerStats(int $id)
    {
        $this->authorizeManage();

        $confirmer = Admin::findOrFail($id);

        return view('marketplace::admin.assignment.confirmers.show', [
            'confirmer' => $confirmer,
            'stats' => $this->assignment->statsFor($id),
            'cases' => $this->caseRepository
                ->scopeQuery(fn ($query) => $query->with(['order'])
                    ->where('assigned_to', $id)
                    ->orderByDesc('id'))
                ->paginate(15),
        ]);
    }

    /**
     * Only a confirmation supervisor (or a full-access admin) may manage
     * assignments.
     */
    protected function authorizeManage(): void
    {
        if (! AssignmentService::canManage()) {
            abort(403);
        }
    }
}
