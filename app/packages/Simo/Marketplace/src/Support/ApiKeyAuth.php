<?php

namespace Simo\Marketplace\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Simo\Marketplace\Models\ApiKey;
use Simo\Marketplace\Repositories\ApiKeyRepository;

class ApiKeyAuth
{
    /**
     * Header carrying the COD order import key.
     */
    public const COD_HEADER = 'X-COD-Import-Key';

    /**
     * Header carrying the product import key.
     */
    public const PRODUCT_HEADER = 'X-Product-Import-Key';

    /**
     * Generate a new import key, store only its hash, and return the
     * plain key once. The plain key is never stored anywhere.
     */
    public static function generate(string $name, string $purpose): array
    {
        $plain = ($purpose === ApiKey::PURPOSE_PRODUCT_IMPORT ? 'mp_prod_' : 'mp_cod_').Str::random(48);

        $key = app(ApiKeyRepository::class)->create([
            'name' => $name,
            'purpose' => $purpose,
            'key_hash' => hash('sha256', $plain),
            'is_active' => true,
        ]);

        return ['key' => $key, 'plain' => $plain];
    }

    /**
     * Authenticate a request against the stored hashed keys for a purpose.
     *
     * Accepts the purpose header or a Bearer token. Returns the key model
     * on success, null on any failure. Touches last_used_at on success.
     */
    public static function authenticate(Request $request, string $purpose): ?ApiKey
    {
        $plain = $request->header($purpose === ApiKey::PURPOSE_PRODUCT_IMPORT ? self::PRODUCT_HEADER : self::COD_HEADER)
            ?? $request->bearerToken();

        if (! $plain) {
            return null;
        }

        $key = app(ApiKeyRepository::class)->findOneWhere([
            'key_hash' => hash('sha256', $plain),
            'purpose' => $purpose,
            'is_active' => true,
        ]);

        if (! $key) {
            return null;
        }

        app(ApiKeyRepository::class)->update(['last_used_at' => now()], $key->id);

        return $key;
    }
}
