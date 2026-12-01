<?php

namespace Simo\Marketplace\Couriers;

class CourierAdapterFactory
{
    /**
     * HTTP couriers whose credentials come from the courier record.
     */
    protected static array $httpCouriers = ['ozone', 'cathedis'];

    /**
     * Resolve a courier adapter by code.
     */
    public static function make(string $code): CourierAdapterInterface
    {
        return match ($code) {
            'amana' => new ManualCourierAdapter,
            'demo' => new DemoCourierAdapter,
            'vitis' => new VitisExpressProvider,
            'sendit' => new SenditProvider,
            'speedaf' => new SpeedafProvider,
            default => in_array($code, self::$httpCouriers, true)
                ? new HttpCourierAdapter($code)
                : throw new \InvalidArgumentException('Unknown courier: '.$code),
        };
    }

    /**
     * Codes of the couriers this package knows about.
     */
    public static function codes(): array
    {
        return [...self::$httpCouriers, 'vitis', 'sendit', 'speedaf', 'amana', 'demo'];
    }

    /**
     * Whether a courier code has been verified end to end against the
     * real carrier API. Demo and Amana need no API; Vitis, Sendit,
     * Speedaf, Ozone and Cathedis are unverified until real keys are
     * entered and Test connection succeeds.
     */
    public static function isVerified(string $code): bool
    {
        return in_array($code, ['demo', 'amana'], true);
    }
}
