<?php

namespace Simo\Marketplace\DataGrids;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class SellerDataGrid extends DataGrid
{
    /**
     * File name used when the grid is exported. The export itself is
     * triggered by the admin export button, which sends export=1 with
     * the request; the grid property stays false so normal listing
     * requests still return JSON.
     */
    protected string $exportFileName = 'sellers';

    /**
     * Prepare query builder.
     */
    public function prepareQueryBuilder(): Builder
    {
        return DB::table('sellers')
            ->select(
                'sellers.id',
                'sellers.shop_name',
                'sellers.slug',
                'sellers.email',
                'sellers.phone',
                'sellers.status',
                'sellers.is_verified',
                'sellers.commission_rate',
                'sellers.created_at',
                DB::raw('(SELECT COUNT(*) FROM products WHERE products.seller_id = sellers.id) as products_count')
            );
    }

    /**
     * Add columns.
     */
    public function prepareColumns(): void
    {
        $this->addColumn([
            'index' => 'shop_name',
            'label' => trans('marketplace::sellers.grid.shop'),
            'type' => 'string',
            'searchable' => true,
            'filterable' => true,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'email',
            'label' => trans('marketplace::sellers.grid.email'),
            'type' => 'string',
            'searchable' => true,
            'filterable' => true,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'phone',
            'label' => trans('marketplace::sellers.grid.phone'),
            'type' => 'string',
            'searchable' => true,
            'filterable' => true,
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'products_count',
            'label' => trans('marketplace::sellers.grid.products'),
            'type' => 'integer',
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'commission_rate',
            'label' => trans('marketplace::sellers.grid.commission'),
            'type' => 'decimal',
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'status',
            'label' => trans('marketplace::sellers.grid.status'),
            'type' => 'string',
            'searchable' => true,
            'filterable' => true,
            'filterable_type' => 'dropdown',
            'filterable_options' => [
                ['label' => trans('marketplace::sellers.grid.pending'), 'value' => 'pending'],
                ['label' => trans('marketplace::sellers.grid.approved'), 'value' => 'approved'],
                ['label' => trans('marketplace::sellers.grid.rejected'), 'value' => 'rejected'],
                ['label' => trans('marketplace::sellers.grid.suspended'), 'value' => 'suspended'],
            ],
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'created_at',
            'label' => trans('marketplace::sellers.grid.created'),
            'type' => 'datetime',
            'sortable' => true,
        ]);

        $this->addColumn([
            'index' => 'is_verified',
            'label' => trans('marketplace::sellers.grid.verified'),
            'type' => 'boolean',
            'sortable' => true,
        ]);
    }

    /**
     * Prepare actions.
     */
    public function prepareActions(): void
    {
        $this->addAction([
            'index' => 'edit',
            'icon' => 'icon-edit',
            'title' => trans('marketplace::sellers.grid.edit'),
            'method' => 'GET',
            'url' => fn ($row) => route('admin.marketplace.sellers.edit', $row->id),
        ]);

        $this->addAction([
            'index' => 'approve',
            'icon' => 'icon-check',
            'title' => trans('marketplace::sellers.grid.approve'),
            'method' => 'POST',
            'url' => fn ($row) => route('admin.marketplace.sellers.approve', $row->id),
            'condition' => fn ($row) => in_array($row->status, ['pending', 'suspended']),
        ]);

        $this->addAction([
            'index' => 'reject',
            'icon' => 'icon-cancel',
            'title' => trans('marketplace::sellers.grid.reject'),
            'method' => 'POST',
            'url' => fn ($row) => route('admin.marketplace.sellers.reject', $row->id),
            'condition' => fn ($row) => $row->status === 'pending',
        ]);

        $this->addAction([
            'index' => 'suspend',
            'icon' => 'icon-pause',
            'title' => trans('marketplace::sellers.grid.suspend'),
            'method' => 'POST',
            'url' => fn ($row) => route('admin.marketplace.sellers.suspend', $row->id),
            'condition' => fn ($row) => $row->status === 'approved',
        ]);

        $this->addAction([
            'index' => 'verify',
            'icon' => 'icon-check',
            'title' => trans('marketplace::sellers.grid.verify'),
            'method' => 'POST',
            'url' => fn ($row) => route('admin.marketplace.sellers.verify', $row->id),
            'condition' => fn ($row) => ! $row->is_verified,
        ]);

        $this->addAction([
            'index' => 'unverify',
            'icon' => 'icon-cancel',
            'title' => trans('marketplace::sellers.grid.unverify'),
            'method' => 'POST',
            'url' => fn ($row) => route('admin.marketplace.sellers.unverify', $row->id),
            'condition' => fn ($row) => (bool) $row->is_verified,
        ]);
    }
}
