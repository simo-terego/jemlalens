<?php

namespace Simo\Marketplace\Database\Seeders;

use Illuminate\Database\Seeder;
use Simo\Marketplace\Repositories\CourierRepository;

class OperationsSeeder extends Seeder
{
    /**
     * Seed the external couriers and the in-house drivers.
     */
    public function run(): void
    {
        $couriers = [
            [
                'type' => 'external',
                'name' => 'Sendit',
                'code' => 'sendit',
                'phone' => null,
                'zone_rates' => ['casablanca' => 20, 'big_cities' => 35, 'north' => 40, 'south' => 45],
                'api_credentials' => null,
                'is_active' => true,
            ],
            [
                'type' => 'external',
                'name' => 'Ozone',
                'code' => 'ozone',
                'phone' => null,
                'zone_rates' => ['casablanca' => 20, 'big_cities' => 35, 'north' => 40, 'south' => 45],
                'api_credentials' => null,
                'is_active' => true,
            ],
            [
                'type' => 'external',
                'name' => 'Cathedis',
                'code' => 'cathedis',
                'phone' => null,
                'zone_rates' => ['casablanca' => 20, 'big_cities' => 35, 'north' => 40, 'south' => 45],
                'api_credentials' => null,
                'is_active' => true,
            ],
            [
                'type' => 'external',
                'name' => 'Vitis Express',
                'code' => 'vitis',
                'phone' => null,
                'zone_rates' => ['casablanca' => 20, 'big_cities' => 35, 'north' => 40, 'south' => 45],
                'api_credentials' => null,
                'is_active' => true,
            ],
            [
                'type' => 'external',
                'name' => 'Speedaf',
                'code' => 'speedaf',
                'phone' => null,
                'zone_rates' => ['casablanca' => 20, 'big_cities' => 35, 'north' => 40, 'south' => 45],
                'api_credentials' => null,
                'is_active' => true,
            ],
            [
                'type' => 'external',
                'name' => 'Amana (manual)',
                'code' => 'amana',
                'phone' => null,
                'zone_rates' => ['casablanca' => 20, 'big_cities' => 35, 'north' => 40, 'south' => 45],
                'api_credentials' => null,
                'is_active' => true,
            ],
            [
                'type' => 'external',
                'name' => 'Demo courier',
                'code' => 'demo',
                'phone' => null,
                'zone_rates' => ['casablanca' => 20, 'big_cities' => 35, 'north' => 40, 'south' => 45],
                'api_credentials' => null,
                'is_active' => true,
            ],
            [
                'type' => 'driver',
                'name' => 'Youssef (Casablanca)',
                'code' => 'driver-youssef',
                'phone' => '0600000001',
                'zone_rates' => ['casablanca' => 15, 'big_cities' => 25, 'north' => 30, 'south' => 35],
                'api_credentials' => null,
                'is_active' => true,
            ],
            [
                'type' => 'driver',
                'name' => 'Karim (Rabat)',
                'code' => 'driver-karim',
                'phone' => '0600000002',
                'zone_rates' => ['casablanca' => 20, 'big_cities' => 15, 'north' => 30, 'south' => 35],
                'api_credentials' => null,
                'is_active' => true,
            ],
        ];

        foreach ($couriers as $courier) {
            app(CourierRepository::class)->updateOrCreate(
                ['code' => $courier['code']],
                $courier
            );
        }
    }
}
