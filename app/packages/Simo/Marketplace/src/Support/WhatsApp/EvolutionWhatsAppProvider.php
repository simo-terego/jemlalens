<?php

namespace Simo\Marketplace\Support\WhatsApp;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Evolution API provider (self-hosted WhatsApp gateway).
 *
 * Sends through the merchant's own Evolution API instance. Without a
 * base URL, API key and instance name this provider is not configured
 * and never makes a call.
 */
class EvolutionWhatsAppProvider implements WhatsAppProviderInterface
{
    public function getName(): string
    {
        return 'evolution';
    }

    public function isConfigured(): bool
    {
        return $this->baseUrl() !== '' && $this->apiKey() !== '' && $this->instance() !== '';
    }

    public function sendText(string $to, string $message): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'message_id' => null, 'error' => 'Evolution API is not configured: set the base URL, API key and instance name.'];
        }

        try {
            $response = Http::withHeaders(['apikey' => $this->apiKey()])
                ->timeout(20)
                ->post(rtrim($this->baseUrl(), '/').'/message/sendText/'.$this->instance(), [
                    'number' => WhatsAppService::normalizePhone($to),
                    'text' => $message,
                ]);
        } catch (\Throwable $e) {
            Log::error('Marketplace: Evolution API request failed.', ['error' => $e->getMessage()]);

            return ['ok' => false, 'message_id' => null, 'error' => $e->getMessage()];
        }

        if (! $response->successful()) {
            return ['ok' => false, 'message_id' => null, 'error' => 'Evolution API responded with HTTP '.$response->status().'.'];
        }

        return ['ok' => true, 'message_id' => $response->json('key.id'), 'error' => null];
    }

    public function sendTemplate(string $to, string $template, array $params, string $locale): array
    {
        $body = $template;

        foreach ($params as $key => $value) {
            $body = str_replace('{'.$key.'}', (string) $value, $body);
        }

        return $this->sendText($to, $body);
    }

    protected function baseUrl(): string
    {
        return (string) (core()->getConfigData('sales.marketplace.whatsapp.evolution_base_url') ?? '');
    }

    protected function apiKey(): string
    {
        return (string) (core()->getConfigData('sales.marketplace.whatsapp.evolution_api_key') ?? '');
    }

    protected function instance(): string
    {
        return (string) (core()->getConfigData('sales.marketplace.whatsapp.evolution_instance') ?? '');
    }
}
