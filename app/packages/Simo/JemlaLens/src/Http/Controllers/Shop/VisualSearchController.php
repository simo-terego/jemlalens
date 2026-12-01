<?php

namespace Simo\JemlaLens\Http\Controllers\Shop;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Simo\JemlaLens\Models\ImageSearch;
use Simo\JemlaLens\Models\WholesaleOffer;
use Simo\JemlaLens\Support\ImageHash;
use Webkul\Shop\Http\Controllers\Controller;

/**
 * Visual search v1 — no AI key. An uploaded photo is hashed with a
 * pure-PHP average hash + dominant colour and ranked against the
 * catalog's offer images; a text query falls back to name matching.
 */
class VisualSearchController extends Controller
{
    /**
     * Search page: photo upload + text query fallback.
     */
    public function show()
    {
        return view('jemlalens::shop.jemlalens.search.index', [
            'results' => null,
            'search' => null,
            'query' => null,
        ]);
    }

    /**
     * Run a visual search (image upload) or a text search.
     */
    public function search(Request $request)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,webp,gif|max:5120',
            'q' => 'nullable|string|max:255',
        ]);

        $offers = WholesaleOffer::query()
            ->with('supplier')
            ->where('status', WholesaleOffer::STATUS_ACTIVE)
            ->get();

        $search = null;
        $results = collect();
        $queryText = $request->input('q');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('jemlalens/searches', 'public');
            $absolutePath = Storage::disk('public')->path($path);

            $hash = ImageHash::hashFromPath($absolutePath);
            $color = ImageHash::dominantColorFromPath($absolutePath);

            $search = ImageSearch::create([
                'image_path' => $path,
                'image_hash' => $hash,
                'results_count' => 0,
            ]);

            $results = $this->matchByImage($offers, $hash, $color, $queryText);
            $search->update(['results_count' => $results->count()]);
        } elseif ($queryText) {
            $results = $this->matchByText($offers, $queryText);
        }

        return view('jemlalens::shop.jemlalens.search.results', [
            'results' => $results,
            'search' => $search,
            'query' => $queryText,
        ]);
    }

    /**
     * Rank offers by image similarity, with a name/keyword fallback
     * for offers that have no image hash yet.
     */
    protected function matchByImage($offers, ?string $hash, ?string $color, ?string $queryText)
    {
        $scored = $offers->map(function (WholesaleOffer $offer) use ($hash, $color) {
            $score = ImageHash::matchScore($hash, $color, $offer->image_hash, $offer->dominant_color);

            return ['offer' => $offer, 'score' => $score];
        })->filter(fn ($row) => $row['score'] !== null && $row['score'] >= 0.5)
            ->sortByDesc('score')
            ->values();

        // Keyword fallback: if the image match found nothing (or the
        // catalog has no hashed images yet), match on the text query.
        if ($scored->isEmpty() && $queryText) {
            return $this->matchByText($offers, $queryText);
        }

        return $scored->take(12);
    }

    /**
     * Rank offers by name match against a text query (all 3 languages).
     */
    protected function matchByText($offers, string $queryText)
    {
        $terms = array_filter(preg_split('/\s+/', mb_strtolower($queryText)));

        return $offers->map(function (WholesaleOffer $offer) use ($terms) {
            $haystack = mb_strtolower(implode(' ', array_filter([
                $offer->name,
                $offer->name_fr,
                $offer->name_ar,
            ])));

            $hits = 0;

            foreach ($terms as $term) {
                if (str_contains($haystack, $term)) {
                    $hits++;
                }
            }

            return ['offer' => $offer, 'score' => $hits > 0 ? $hits / count($terms) : null];
        })->filter(fn ($row) => $row['score'] !== null)
            ->sortByDesc('score')
            ->values()
            ->take(12);
    }
}
