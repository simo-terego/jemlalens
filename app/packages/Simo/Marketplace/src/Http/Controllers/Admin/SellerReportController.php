<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use Simo\Marketplace\Models\SellerReport;
use Simo\Marketplace\Repositories\SellerReportRepository;
use Webkul\Admin\Http\Controllers\Controller;

/**
 * Admin review of shop reports. Reviewing a report only records the
 * administrator's decision; it never acts on the seller automatically.
 */
class SellerReportController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected SellerReportRepository $sellerReportRepository
    ) {}

    /**
     * List all reports, newest first, with the reported seller.
     */
    public function index()
    {
        $reports = $this->sellerReportRepository
            ->scopeQuery(fn ($query) => $query->with(['seller'])->orderByDesc('id'))
            ->paginate(15);

        return view('marketplace::admin.seller-reports.index', [
            'reports' => $reports,
        ]);
    }

    /**
     * Mark a pending report as reviewed.
     */
    public function review(int $id)
    {
        $report = $this->sellerReportRepository->findOrFail($id);

        if ($report->status !== SellerReport::STATUS_PENDING) {
            return redirect()->route('admin.marketplace.seller_reports.index')
                ->with('error', trans('marketplace::sellers.flash.only_a_pending_report_2'));
        }

        $this->sellerReportRepository->update([
            'status' => SellerReport::STATUS_REVIEWED,
            'resolved_by' => auth('admin')->id(),
            'resolved_at' => now(),
        ], $id);

        return redirect()->route('admin.marketplace.seller_reports.index')
            ->with('success', trans('marketplace::sellers.flash.report_marked_as_reviewed'));
    }

    /**
     * Dismiss a pending report.
     */
    public function dismiss(int $id)
    {
        $report = $this->sellerReportRepository->findOrFail($id);

        if ($report->status !== SellerReport::STATUS_PENDING) {
            return redirect()->route('admin.marketplace.seller_reports.index')
                ->with('error', trans('marketplace::sellers.flash.only_a_pending_report'));
        }

        $this->sellerReportRepository->update([
            'status' => SellerReport::STATUS_DISMISSED,
            'resolved_by' => auth('admin')->id(),
            'resolved_at' => now(),
        ], $id);

        return redirect()->route('admin.marketplace.seller_reports.index')
            ->with('success', trans('marketplace::sellers.flash.report_dismissed'));
    }
}
