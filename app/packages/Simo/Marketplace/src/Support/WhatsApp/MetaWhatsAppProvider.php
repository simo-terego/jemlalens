<?php

namespace Simo\Marketplace\Support\WhatsApp;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Meta WhatsApp Cloud API provider.
 *
 * Sends through graph.facebook.com with the phone number id and a
 * permanent access token from the Meta WhatsApp Business account.
 * Templates must be approved by Meta per language before they send.
 * Without a token and phone number id this provider is not configured
 * and never makes a call.
 */
class MetaWhatsAppProvider implements WhatsAppProviderInterface
{
    public function getName(): string
    {
        return 'meta';
    }

    public function isConfigured(): bool
    {
        return $this->accessToken() !== '' && $this->phoneNumberId() !== '';
    }

    public function sendText(string $to, string $message): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'message_id' => null, 'error' => 'Meta WhatsApp is not configured: set the access token and phone number id.'];
        }

        return $this->post([
            'messaging_product' => 'whatsapp',
            'to' => WhatsAppService::normalizePhone($to),
            'type' => 'text',
            'text' => ['body' => $message],
        ]);
    }

    public function sendTemplate(string $to, string $template, array $params, string $locale): array
    {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'message_id' => null, 'error' => 'Meta WhatsApp is not configured: set the access token and phone number id.'];
        }

        return $this->post([
            'messaging_product' => 'whatsapp',
            'to' => WhatsAppService::normalizePhone($to),
            'type' => 'template',
            'template' => [
                'name' => $template,
                'language' => ['code' => $locale],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => array_map(fn ($value) => ['type' => 'text', 'text' => (string) $value], array_values($params)),
                    ],
                ],
            ],
        ]);
    }

    /**
     * Post a message payload to the Meta Graph API.
     */
    protected function post(array $payload): array
    {
        try {
            $response = Http::withToken($this->accessToken())
                ->timeout(20)
                ->post('https://graph.facebook.com/v21.0/'.$this->phoneNumberId().'/messages', $payload);
        } catch (\Throwable $e) {
            Log::error('Marketplace: Meta WhatsApp request failed.', ['error' => $e->getMessage()]);

            return ['ok' => false, 'message_id' => null, 'error' => $e->getMessage()];
        }

        if (! $response->successful()) {
            Log::error('Marketplace: Meta WhatsApp rejected the message.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return ['ok' => false, 'message_id' => null, 'error' => 'Meta WhatsApp responded with HTTP '.$response->status().'.'];
        }

        return ['ok' => true, 'message_id' => $response->json('messages.0.id'), 'error' => null];
    }

    protected function accessToken(): string
    {
        return (string) (core()->getConfigData('sales.marketplace.whatsapp.meta_access_token') ?? '');
    }

    protected function phoneNumberId(): string
    {
        return (string) (core()->getConfigData('sales.marketplace.whatsapp.meta_phone_number_id') ?? '');
    }
}
