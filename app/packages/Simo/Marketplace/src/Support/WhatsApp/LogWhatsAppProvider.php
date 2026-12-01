<?php

namespace Simo\Marketplace\Support\WhatsApp;

use Illuminate\Support\Facades\Log;

/**
 * Log provider: writes every message to the Laravel log instead of
 * sending it. This is the default provider, so nothing is ever sent
 * to a real phone until Simo picks Meta or Evolution and enters keys.
 */
class LogWhatsAppProvider implements WhatsAppProviderInterface
{
    public function getName(): string
    {
        return 'log';
    }

    public function isConfigured(): bool
    {
        return true;
    }

    public function sendText(string $to, string $message): array
    {
        Log::info('Marketplace WhatsApp (log provider): outgoing text message.', [
            'to' => $to,
            'message' => $message,
        ]);

        return ['ok' => true, 'message_id' => 'log-'.uniqid(), 'error' => null];
    }

    public function sendTemplate(string $to, string $template, array $params, string $locale): array
    {
        Log::info('Marketplace WhatsApp (log provider): outgoing template message.', [
            'to' => $to,
            'template' => $template,
            'locale' => $locale,
            'params' => $params,
        ]);

        return ['ok' => true, 'message_id' => 'log-'.uniqid(), 'error' => null];
    }
}
