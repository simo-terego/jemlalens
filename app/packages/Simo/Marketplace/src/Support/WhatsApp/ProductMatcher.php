<?php

namespace Simo\Marketplace\Support\WhatsApp;

use Illuminate\Support\Facades\DB;

/**
 * Matches products mentioned in a customer message by searching the
 * product flat table for the message's longest words.
 */
class ProductMatcher
{
    /**
     * Find up to 5 products whose names contain a word from the message.
     *
     * Returns a list of ['product_id' => int, 'name' => string].
     */
    public static function match(string $text, string $locale = 'en'): array
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text)) ?: [];

        $words = array_values(array_unique(array_filter($words, fn ($word) => mb_strlen($word) >= 4)));

        if ($words === []) {
            return [];
        }

        $query = DB::table('product_flat')->select(['product_id', 'name'])->where('locale', $locale)->where('status', 1);

        $query->where(function ($nested) use ($words) {
            foreach ($words as $word) {
                $nested->orWhere('name', 'like', '%'.$word.'%');
            }
        });

        return $query->limit(5)->get()->map(fn ($row) => [
            'product_id' => (int) $row->product_id,
            'name' => (string) $row->name,
        ])->all();
    }
}
