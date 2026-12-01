<?php

namespace Simo\Marketplace\Http\Controllers\Admin\Operations;

use Simo\Marketplace\Support\Krayin\KrayinCrmService;
use Webkul\Admin\Http\Controllers\Controller;

class KrayinTestController extends Controller
{
    /**
     * Test the Krayin connection with the settings saved in admin
     * configuration and show the real result (never a faked success).
     */
    public function test(KrayinCrmService $service)
    {
        $result = $service->testConnection();

        return redirect()->route('admin.marketplace.operations.dashboard')
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
