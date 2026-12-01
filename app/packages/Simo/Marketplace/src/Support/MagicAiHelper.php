<?php

namespace Simo\Marketplace\Support;

use Illuminate\Support\Facades\DB;
use Webkul\MagicAI\AiProvider;
use Webkul\MagicAI\MagicAI;

class MagicAiHelper
{
    /**
     * Translate content through core MagicAI only when an AI provider key
     * is configured in admin settings. Without a key the original content
     * is returned untouched and no AI call is attempted.
     */
    public static function translate(string $content, string $locale): string
    {
        if (! self::configured()) {
            return $content;
        }

        try {
            return app(MagicAI::class)->translate($content, $locale);
        } catch (\Throwable) {
            return $content;
        }
    }

    /**
     * Whether at least one AI provider key (or an Ollama URL) is saved in
     * admin settings (magic_ai.providers.{provider}.api_key).
     */
    public static function configured(): bool
    {
        return self::configuredProvider() !== null;
    }

    /**
     * First configured provider, or null when none is configured.
     */
    public static function configuredProvider(): ?string
    {
        foreach (AiProvider::textProviders() as $lab) {
            $provider = $lab->value;

            if ($provider === 'ollama') {
                if (self::ollamaExplicitlyConfigured()) {
                    return $provider;
                }

                continue;
            }

            if (core()->getConfigData("magic_ai.providers.{$provider}.api_key")) {
                return $provider;
            }
        }

        return null;
    }

    /**
     * Ollama ships with a default URL (http://localhost:11434), so the
     * bare default must not count as configured. Only an explicitly
     * saved URL or API key in core_config counts.
     */
    protected static function ollamaExplicitlyConfigured(): bool
    {
        return DB::table('core_config')
            ->whereIn('code', [
                'magic_ai.providers.ollama.url',
                'magic_ai.providers.ollama.api_key',
            ])
            ->whereNotNull('value')
            ->where('value', '<>', '')
            ->exists();
    }

    /**
     * Admin notice shown when no AI key is configured.
     */
    public static function notConfiguredNotice(): string
    {
        return trans('marketplace::api.magic_ai.not_configured');
    }
}
