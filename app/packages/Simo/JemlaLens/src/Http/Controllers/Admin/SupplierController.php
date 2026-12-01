<?php

namespace Simo\JemlaLens\Http\Controllers\Admin;

use Illuminate\Support\Facades\Schema;
use Simo\JemlaLens\Models\Supplier;
use Webkul\Admin\Http\Controllers\Controller;

class SupplierController extends Controller
{
    /**
     * Supplier approval list.
     *
     * Renders an empty state when the suppliers table does not exist yet
     * (migrations not run) or holds no rows — Stage E seeds it later.
     */
    public function index()
    {
        $suppliers = Schema::hasTable('suppliers')
            ? Supplier::query()->withCount('offers')->orderByDesc('verified')->orderBy('name')->get()
            : collect();

        return view('jemlalens::admin.suppliers.index', [
            'suppliers' => $suppliers,
        ]);
    }

    /**
     * Approve a supplier (onboarding approval).
     */
    public function approve(int $id)
    {
        return $this->setVerified($id, true, 'approved');
    }

    /**
     * Reject a supplier.
     */
    public function reject(int $id)
    {
        return $this->setVerified($id, false, 'rejected');
    }

    /**
     * Grant the verified badge.
     */
    public function verify(int $id)
    {
        return $this->setVerified($id, true, 'verified_message');
    }

    /**
     * Remove the verified badge.
     */
    public function unverify(int $id)
    {
        return $this->setVerified($id, false, 'unverified_message');
    }

    /**
     * The suppliers table has no separate approval status column: approval
     * IS verification (the `verified` flag + `verified_at`), so approve and
     * verify share the same effect with different confirmation messages.
     */
    protected function setVerified(int $id, bool $verified, string $messageKey)
    {
        if (! Schema::hasTable('suppliers')) {
            return redirect()->route('admin.jemlalens.suppliers.index')
                ->with('error', trans('jemlalens::app.admin.common.not_available'));
        }

        $supplier = Supplier::query()->findOrFail($id);

        $supplier->update([
            'verified' => $verified,
            'verified_at' => $verified ? now() : null,
        ]);

        return redirect()->route('admin.jemlalens.suppliers.index')
            ->with('success', trans('jemlalens::app.admin.suppliers.'.$messageKey));
    }
}
