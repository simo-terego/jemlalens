<?php

namespace Simo\Marketplace\Http\Controllers\Admin\Operations;

use Illuminate\Http\Request;
use Simo\Marketplace\Couriers\CourierAdapterFactory;
use Simo\Marketplace\Models\Courier;
use Simo\Marketplace\Repositories\CourierRepository;
use Webkul\Admin\Http\Controllers\Controller;

class CourierController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected CourierRepository $courierRepository
    ) {}

    /**
     * List couriers and drivers.
     */
    public function index()
    {
        $couriers = $this->courierRepository->all()->sortBy('type')->sortBy('name');

        return view('marketplace::admin.operations.couriers.index', [
            'couriers' => $couriers,
        ]);
    }

    /**
     * Show the form for creating a courier or driver.
     */
    public function create()
    {
        return view('marketplace::admin.operations.couriers.form', [
            'courier' => null,
            'externalCodes' => CourierAdapterFactory::codes(),
        ]);
    }

    /**
     * Store a courier or driver.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:external,driver',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:marketplace_couriers,code',
            'phone' => 'nullable|string|max:50',
            'zone_rates.casablanca' => 'nullable|numeric|min:0',
            'zone_rates.big_cities' => 'nullable|numeric|min:0',
            'zone_rates.north' => 'nullable|numeric|min:0',
            'zone_rates.south' => 'nullable|numeric|min:0',
            'api_url' => 'nullable|string|max:500',
            'api_key' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        $credentials = [];

        if (! empty($data['api_url'])) {
            $credentials['api_url'] = $data['api_url'];
        }

        if (! empty($data['api_key'])) {
            $credentials['api_key'] = $data['api_key'];
        }

        $this->courierRepository->create([
            'type' => $data['type'],
            'name' => $data['name'],
            'code' => $data['code'],
            'phone' => $data['phone'] ?? null,
            'zone_rates' => $data['zone_rates'] ?? null,
            'api_credentials' => $credentials ?: null,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        return redirect()->route('admin.marketplace.operations.couriers.index')
            ->with('success', 'Courier saved.');
    }

    /**
     * Show the form for editing a courier or driver.
     */
    public function edit(int $id)
    {
        $courier = $this->courierRepository->findOrFail($id);

        return view('marketplace::admin.operations.couriers.form', [
            'courier' => $courier,
            'externalCodes' => CourierAdapterFactory::codes(),
        ]);
    }

    /**
     * Update a courier or driver.
     */
    public function update(Request $request, int $id)
    {
        $courier = $this->courierRepository->findOrFail($id);

        $data = $request->validate([
            'type' => 'required|in:external,driver',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:marketplace_couriers,code,'.$id,
            'phone' => 'nullable|string|max:50',
            'zone_rates.casablanca' => 'nullable|numeric|min:0',
            'zone_rates.big_cities' => 'nullable|numeric|min:0',
            'zone_rates.north' => 'nullable|numeric|min:0',
            'zone_rates.south' => 'nullable|numeric|min:0',
            'api_url' => 'nullable|string|max:500',
            'api_key' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        $credentials = $courier->api_credentials ?? [];

        if (array_key_exists('api_url', $data)) {
            $credentials['api_url'] = $data['api_url'];
        }

        if (! empty($data['api_key'])) {
            $credentials['api_key'] = $data['api_key'];
        }

        $this->courierRepository->update([
            'type' => $data['type'],
            'name' => $data['name'],
            'code' => $data['code'],
            'phone' => $data['phone'] ?? null,
            'zone_rates' => $data['zone_rates'] ?? null,
            'api_credentials' => $credentials ?: null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ], $id);

        return redirect()->route('admin.marketplace.operations.couriers.index')
            ->with('success', 'Courier updated.');
    }

    /**
     * Test the courier provider connection without creating anything.
     */
    public function test(int $id)
    {
        $courier = $this->courierRepository->findOrFail($id);

        $result = CourierAdapterFactory::make($courier->code)->testConnection($courier);

        if ($result['ok'] ?? false) {
            return redirect()->route('admin.marketplace.operations.couriers.index')
                ->with('success', trans('marketplace::couriers.test_ok'));
        }

        return redirect()->route('admin.marketplace.operations.couriers.index')
            ->with('error', trans('marketplace::couriers.test_failed', ['error' => $result['error'] ?? 'Unknown error.']));
    }

    /**
     * Toggle a courier or driver active/inactive.
     */
    public function toggle(int $id)
    {
        $courier = $this->courierRepository->findOrFail($id);

        $this->courierRepository->update([
            'is_active' => ! $courier->is_active,
        ], $id);

        return redirect()->route('admin.marketplace.operations.couriers.index')
            ->with('success', 'Courier '.($courier->is_active ? 'deactivated.' : 'activated.'));
    }
}
