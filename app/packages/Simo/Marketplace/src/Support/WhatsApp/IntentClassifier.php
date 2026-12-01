<?php

namespace Simo\Marketplace\Support\WhatsApp;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * OpenAI-compatible intent classifier for inbound WhatsApp replies.
 *
 * The AI features stay OFF without an API key: enabled() is false,
 * classify() returns intent "unknown" with ai_enabled false, and no
 * AI API is ever called. No key is ever invented. With a key, the
 * classifier calls the configured OpenAI-compatible endpoint and falls
 * back to plain keyword matching only when that call fails, labelled
 * as a keyword fallback.
 */
class IntentClassifier
{
    /**
     * Intents the classifier can return.
     */
    public const INTENTS = ['confirm', 'cancel', 'change_address', 'ask_product', 'other', 'unknown'];

    /**
     * Whether the AI classifier is available (an API key is configured).
     */
    public static function enabled(): bool
    {
        return self::apiKey() !== '';
    }

    /**
     * Classify an inbound customer message.
     *
     * Returns ['intent' => string, 'confidence' => float, 'method' => string, 'ai_enabled' => bool].
     */
    public static function classify(string $text): array
    {
        if (! self::enabled()) {
            return ['intent' => 'unknown', 'confidence' => 0.0, 'method' => 'disabled', 'ai_enabled' => false];
        }

        try {
            $response = Http::withToken(self::apiKey())
                ->timeout(20)
                ->post(rtrim(self::baseUrl(), '/').'/chat/completions', [
                    'model' => self::model(),
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Classify this Moroccan customer WhatsApp reply about a cash-on-delivery order into exactly one intent: confirm, cancel, change_address, ask_product, other. Reply with only the intent word.',
                        ],
                        ['role' => 'user', 'content' => $text],
                    ],
                    'temperature' => 0,
                    'max_tokens' => 10,
                ]);

            if ($response->successful()) {
                $intent = strtolower(trim((string) ($response->json('choices.0.message.content') ?? '')));

                if (in_array($intent, self::INTENTS, true)) {
                    return ['intent' => $intent, 'confidence' => 0.9, 'method' => 'ai', 'ai_enabled' => true];
                }
            }

            Log::warning('Marketplace: intent classifier call failed, using keyword fallback.', [
                'status' => $response->status(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Marketplace: intent classifier call failed, using keyword fallback.', ['error' => $e->getMessage()]);
        }

        return [...self::keywordClassify($text), 'ai_enabled' => true];
    }

    /**
     * Plain keyword fallback, used only when the AI call fails.
     */
    public static function keywordClassify(string $text): array
    {
        $lower = mb_strtolower($text);

        if (preg_match('/\b(yes|oui|confirm|confirmer|ok|نعم|أكد|اوكي)\b/u', $lower)) {
            return ['intent' => 'confirm', 'confidence' => 0.7, 'method' => 'keyword'];
        }

        if (preg_match('/\b(no|non|cancel|annuler|refus|لا|إلغاء|الغاء)\b/u', $lower)) {
            return ['intent' => 'cancel', 'confidence' => 0.7, 'method' => 'keyword'];
        }

        if (preg_match('/(address|adresse|عنوان|ville|مدينة)/u', $lower)) {
            return ['intent' => 'change_address', 'confidence' => 0.6, 'method' => 'keyword'];
        }

        if (preg_match('/(price|prix|ثمن|كم|combien|product|produit|منتج)/u', $lower)) {
            return ['intent' => 'ask_product', 'confidence' => 0.6, 'method' => 'keyword'];
        }

        return ['intent' => 'other', 'confidence' => 0.5, 'method' => 'keyword'];
    }

    protected static function apiKey(): string
    {
        return (string) (core()->getConfigData('sales.marketplace.whatsapp.openai_api_key') ?? '');
    }

    protected static function baseUrl(): string
    {
        return (string) (core()->getConfigData('sales.marketplace.whatsapp.openai_base_url') ?? 'https://api.openai.com/v1');
    }

    protected static function model(): string
    {
        return (string) (core()->getConfigData('sales.marketplace.whatsapp.openai_model') ?? 'gpt-4o-mini');
    }
}
