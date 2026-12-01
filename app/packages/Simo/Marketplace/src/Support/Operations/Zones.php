<?php

namespace Simo\Marketplace\Support\Operations;

class Zones
{
    /**
     * Cities in the big-cities zone.
     */
    public const BIG_CITIES = [
        'Rabat',
        'Marrakech',
        'Fes',
        'Agadir',
        'Meknes',
        'Kenitra',
        'Sale',
    ];

    /**
     * Cities in the north zone.
     */
    public const NORTH_CITIES = [
        'Tanger',
        'Tetouan',
        'Nador',
        'Oujda',
    ];

    /**
     * Resolve the zone key for a city: casablanca, big_cities, north, south.
     */
    public static function zoneForCity(?string $city): string
    {
        $city = trim((string) $city);

        if (strcasecmp('Casablanca', $city) === 0) {
            return 'casablanca';
        }

        foreach (self::BIG_CITIES as $bigCity) {
            if (strcasecmp($bigCity, $city) === 0) {
                return 'big_cities';
            }
        }

        foreach (self::NORTH_CITIES as $northCity) {
            if (strcasecmp($northCity, $city) === 0) {
                return 'north';
            }
        }

        return 'south';
    }
}
