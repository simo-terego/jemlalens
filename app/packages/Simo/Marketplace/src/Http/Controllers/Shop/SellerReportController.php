<?php

namespace Simo\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Simo\Marketplace\Models\SellerReport;
use Simo\Marketplace\Repositories\SellerReportRepository;
use Simo\Marketplace\Repositories\SellerRepository;
use Webkul\Shop\Http\Controllers\Controller;

class SellerReportController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected SellerRepository $sellerRepository,
        protected SellerReportRepository $sellerReportRepository
    ) {}

    /**
     * File a report about an approved seller's shop. Filing a report
     * never changes the seller; an administrator reviews it later.
     */
    public function store(Request $request, string $slug)
    {
        $seller = $this->sellerRepository->findOneWhere([
            'slug' => $slug,
            'status' => 'approved',
        ]);

        if (! $seller) {
            abort(404);
        }

        $request->validate([
            'reason' => ['required', Rule::in(SellerReport::REASONS)],
            'message' => 'nullable|string|max:1000',
            'reporter_name' => 'nullable|string|max:255',
            'reporter_email' => 'nullable|email|max:255',
        ]);

        $this->sellerReportRepository->create([
            'seller_id' => $seller->id,
            'reason' => $request->input('reason'),
            'message' => $request->input('message'),
            'reporter_name' => $request->input('reporter_name'),
            'reporter_email' => $request->input('reporter_email'),
            'status' => SellerReport::STATUS_PENDING,
        ]);

        return redirect()->back()
            ->with('success', trans('marketplace::sellers.report_success'));
    }
}
