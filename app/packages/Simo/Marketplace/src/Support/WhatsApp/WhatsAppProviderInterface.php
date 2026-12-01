<?php

namespace Simo\Marketplace\Support\WhatsApp;

interface WhatsAppProviderInterface
{
    /**
     * Provider code (log, meta, evolution).
     */
    public function getName(): string;

    /**
     * Whether the provider has everything it needs to send.
     */
    public function isConfigured(): bool;

    /**
     * Send a plain text WhatsApp message.
     *
     * Returns ['ok' => bool, 'message_id' => ?string, 'error' => ?string].
     */
    public function sendText(string $to, string $message): array;

    /**
     * Send a WhatsApp template message.
     *
     * Returns ['ok' => bool, 'message_id' => ?string, 'error' => ?string].
     */
    public function sendTemplate(string $to, string $template, array $params, string $locale): array;
}
