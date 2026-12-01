<?php

namespace Simo\Marketplace\Carriers;

use Webkul\Checkout\Facades\Cart;
use Webkul\Checkout\Models\CartShippingRate;
use Webkul\Shipping\Carriers\AbstractShipping;

class MarketplaceZone extends AbstractShipping
{
    /**
     * Shipping method carrier code.
     */
    protected $code = 'marketplace_zone';

    /**
     * Shipping method code.
     */
    protected $method = 'marketplace_zone_marketplace_zone';

    /**
     * Cities in the big-cities zone (35 MAD by default).
     */
    protected array $bigCities = [
        'Rabat',
        'Marrakech',
        'Fes',
        'Agadir',
        'Meknes',
        'Kenitra',
        'Sale',
    ];

    /**
     * Cities in the north zone (40 MAD by default).
     */
    protected array $northCities = [
        'Tanger',
        'Tetouan',
        'Nador',
        'Oujda',
    ];

    /**
     * Calculate the zone-based rate for the cart shipping city.
     *
     * @return CartShippingRate|false
     */
    public function calculate()
    {
        if (! $this->isAvailable()) {
            return false;
        }

        $cart = Cart::getCart();

        if (! $cart) {
            return false;
        }

        $city = $cart->shipping_address?->city
            ?? $cart->billing_address?->city;

        $rate = $this->rateForCity($city);

        $cartShippingRate = new CartShippingRate;

        $cartShippingRate->carrier = $this->getCode();
        $cartShippingRate->carrier_title = $this->getConfigData('title') ?: 'Marketplace Zone Shipping';
        $cartShippingRate->method = $this->getMethod();
        $cartShippingRate->method_title = $this->getConfigData('title') ?: 'Marketplace Zone Shipping';
        $cartShippingRate->method_description = $this->getConfigData('description');
        $cartShippingRate->price = core()->convertPrice($rate);
        $cartShippingRate->base_price = $rate;

        return $cartShippingRate;
    }

    /**
     * Checks if shipping method is available.
     */
    public function isAvailable(): bool
    {
        return (bool) $this->getConfigData('active');
    }

    /**
     * Resolve the shipping price for a city: admin per-city rates first,
     * then the zone rates, then the configured default rate.
     */
    public function rateForCity(?string $city): float
    {
        $city = trim((string) $city);

        foreach ($this->parsePerCityRates() as $configuredCity => $configuredRate) {
            if (strcasecmp($configuredCity, $city) === 0) {
                return (float) $configuredRate;
            }
        }

        if (strcasecmp('Casablanca', $city) === 0) {
            return (float) ($this->getConfigData('casablanca_rate') ?: 20);
        }

        foreach ($this->bigCities as $bigCity) {
            if (strcasecmp($bigCity, $city) === 0) {
                return (float) ($this->getConfigData('big_cities_rate') ?: 35);
            }
        }

        foreach ($this->northCities as $northCity) {
            if (strcasecmp($northCity, $city) === 0) {
                return (float) ($this->getConfigData('north_rate') ?: 40);
            }
        }

        return (float) ($this->getConfigData('default_rate') ?: 45);
    }

    /**
     * Parse the admin per-city rates textarea ("City:rate" per line).
     */
    protected function parsePerCityRates(): array
    {
        $rates = [];

        $raw = (string) ($this->getConfigData('per_city_rates') ?? '');

        foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
            if (! str_contains($line, ':')) {
                continue;
            }

            [$city, $rate] = array_map('trim', explode(':', $line, 2));

            if ($city !== '' && is_numeric($rate)) {
                $rates[$city] = (float) $rate;
            }
        }

        return $rates;
    }
}
