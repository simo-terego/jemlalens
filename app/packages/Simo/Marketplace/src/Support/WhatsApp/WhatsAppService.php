<?php

namespace Simo\Marketplace\Support\WhatsApp;

use Illuminate\Support\Facades\Log;
use Simo\Marketplace\Models\CodCase;
use Simo\Marketplace\Models\Shipment;
use Simo\Marketplace\Repositories\ConversationMessageRepository;
use Simo\Marketplace\Repositories\ConversationRepository;

/**
 * WhatsApp sending service for COD confirmations, tracking updates
 * and abandoned-cart reminders.
 *
 * The configured provider comes from admin settings and defaults to
 * the log provider, so nothing reaches a real phone until Simo picks
 * Meta or Evolution and enters keys. Real notifications (tracking
 * changes, reminders) only send when a real provider is configured;
 * the log provider records them in the log instead.
 */
class WhatsAppService
{
    /**
     * The configured provider code.
     */
    public static function providerCode(): string
    {
        return (string) (core()->getConfigData('sales.marketplace.whatsapp.provider') ?? 'log');
    }

    /**
     * Whether a real (non-log) provider is selected and configured.
     */
    public static function isRealProviderConfigured(): bool
    {
        $provider = WhatsAppProviderFactory::make();

        return $provider->getName() !== 'log' && $provider->isConfigured();
    }

    /**
     * Send the COD order-confirmation message for a case.
     */
    public static function sendOrderConfirmation(CodCase $case, string $locale = 'ar'): array
    {
        $phone = $case->customer_phone;

        if (! $phone) {
            return ['ok' => false, 'message_id' => null, 'error' => 'No customer phone on this case.'];
        }

        $order = $case->order;

        $message = self::renderTemplate('template_order_confirmation', [
            'customer_name' => trim(($order?->customer_first_name ?? '').' '.($order?->customer_last_name ?? '')),
            'order_id' => (string) ($order?->increment_id ?? $case->order_id),
            'total' => number_format((float) $case->cod_amount, 2).' MAD',
            'store_name' => (string) (core()->getConfigData('general.content.shop.title') ?? config('app.name')),
        ], $locale);

        $result = WhatsAppProviderFactory::make()->sendText($phone, $message);

        self::logConversation($case, $phone, $message, 'out');

        return $result;
    }

    /**
     * Notify the customer that a shipment changed status.
     *
     * Silently skipped when no real WhatsApp provider is configured:
     * tracking updates are real customer notifications, not log noise.
     */
    public static function sendTrackingUpdate(Shipment $shipment, string $status): bool
    {
        if (! self::isRealProviderConfigured()) {
            return false;
        }

        $order = $shipment->order;

        $phone = $order?->shipping_address?->phone ?? $order?->billing_address?->phone;

        if (! $phone) {
            return false;
        }

        $message = self::renderTemplate('template_delivery_update', [
            'customer_name' => trim(($order?->customer_first_name ?? '').' '.($order?->customer_last_name ?? '')),
            'order_id' => (string) ($order?->increment_id ?? $shipment->order_id),
            'tracking_number' => (string) ($shipment->tracking_number ?? ''),
            'status' => $status,
            'store_name' => (string) (core()->getConfigData('general.content.shop.title') ?? config('app.name')),
        ], 'ar');

        $result = WhatsAppProviderFactory::make()->sendText($phone, $message);

        return (bool) ($result['ok'] ?? false);
    }

    /**
     * Send an abandoned-cart reminder to a phone number.
     */
    public static function sendAbandonedCartReminder(string $phone, array $productNames, string $locale = 'ar'): array
    {
        $message = self::renderTemplate('template_abandoned_cart', [
            'products' => implode(', ', $productNames),
            'store_name' => (string) (core()->getConfigData('general.content.shop.title') ?? config('app.name')),
        ], $locale);

        $result = WhatsAppProviderFactory::make()->sendText($phone, $message);

        Log::info('Marketplace: abandoned-cart reminder sent.', [
            'to' => $phone,
            'ok' => $result['ok'] ?? false,
        ]);

        return $result;
    }

    /**
     * Render a trilingual template from settings, replacing placeholders.
     */
    public static function renderTemplate(string $field, array $params, string $locale = 'ar'): string
    {
        $template = (string) (core()->getConfigData('sales.marketplace.whatsapp.'.$field) ?? '');

        if ($template === '') {
            $template = self::defaultTemplate($field);
        }

        foreach ($params as $key => $value) {
            $template = str_replace('{'.$key.'}', (string) $value, $template);
        }

        return $template;
    }

    /**
     * Normalize a Moroccan phone number to international format.
     */
    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/[^0-9+]/', '', $phone) ?? '';

        if (str_starts_with($digits, '+')) {
            return $digits;
        }

        if (str_starts_with($digits, '212')) {
            return '+'.$digits;
        }

        if (str_starts_with($digits, '0')) {
            return '+212'.substr($digits, 1);
        }

        return '+212'.$digits;
    }

    /**
     * Record an outgoing message on the case conversation, if any.
     */
    protected static function logConversation(CodCase $case, string $phone, string $message, string $direction): void
    {
        try {
            $conversation = app(ConversationRepository::class)->findOneWhere(['cod_case_id' => $case->id])
                ?? app(ConversationRepository::class)->create([
                    'customer_phone' => $phone,
                    'cod_case_id' => $case->id,
                    'order_id' => $case->order_id,
                    'channel' => 'whatsapp',
                ]);

            app(ConversationMessageRepository::class)->create([
                'conversation_id' => $conversation->id,
                'direction' => $direction,
                'body' => $message,
            ]);

            app(ConversationRepository::class)->update(['last_message_at' => now()], $conversation->id);
        } catch (\Throwable $e) {
            Log::warning('Marketplace: could not log WhatsApp conversation.', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Fallback template text when no template is saved in settings.
     */
    protected static function defaultTemplate(string $field): string
    {
        return match ($field) {
            'template_order_confirmation' => 'Hello {customer_name}, your order {order_id} ({total}) is received. Please reply YES to confirm or NO to cancel. — {store_name}',
            'template_delivery_update' => 'Hello {customer_name}, your order {order_id} is now: {status}. Tracking: {tracking_number}. — {store_name}',
            'template_abandoned_cart' => 'Hello, you left {products} in your cart at {store_name}. Complete your order — payment on delivery.',
            default => '',
        };
    }
}
