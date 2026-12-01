<?php

namespace Simo\Marketplace\Support\WhatsApp;

class WhatsAppProviderFactory
{
    /**
     * Resolve a WhatsApp provider by code. Defaults to the log provider.
     */
    public static function make(?string $code = null): WhatsAppProviderInterface
    {
        $code ??= (string) (core()->getConfigData('sales.marketplace.whatsapp.provider') ?? 'log');

        return match ($code) {
            'meta' => new MetaWhatsAppProvider,
            'evolution' => new EvolutionWhatsAppProvider,
            default => new LogWhatsAppProvider,
        };
    }

    /**
     * Provider codes the admin settings offer.
     */
    public static function codes(): array
    {
        return ['log', 'meta', 'evolution'];
    }
}
