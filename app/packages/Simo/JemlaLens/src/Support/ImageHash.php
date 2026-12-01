<?php

namespace Simo\JemlaLens\Support;

/**
 * Visual search v1: no AI key, no external service.
 *
 * Every catalog image gets two cheap signatures:
 *  - an average hash (aHash): the image downscaled to 8x8 greyscale,
 *    one bit per pixel (brighter than the mean or not) -> 16 hex chars.
 *  - a dominant colour: the most frequent colour bucket of a 32x32
 *    downscale, as a #rrggbb hex string.
 *
 * A query image is scored against each offer with
 * 70% hash similarity (hamming distance) + 30% colour similarity.
 * Seeds must fill `image_hash` / `dominant_color` on wholesale_offers
 * with ImageHash::hashFromPath() / ImageHash::dominantColorFromPath()
 * or image matching degrades to the name/keyword fallback.
 */
class ImageHash
{
    /**
     * Average hash of an image file, 16 hex chars, or null if unreadable.
     */
    public static function hashFromPath(string $path): ?string
    {
        $image = self::loadImage($path);

        if (! $image) {
            return null;
        }

        $small = imagecreatetruecolor(8, 8);
        imagecopyresampled($small, $image, 0, 0, 0, 0, 8, 8, imagesx($image), imagesy($image));
        imagedestroy($image);

        $grays = [];
        $sum = 0;

        for ($y = 0; $y < 8; $y++) {
            for ($x = 0; $x < 8; $x++) {
                $rgb = imagecolorat($small, $x, $y);
                $gray = (int) (0.299 * (($rgb >> 16) & 0xFF) + 0.587 * (($rgb >> 8) & 0xFF) + 0.114 * ($rgb & 0xFF));
                $grays[] = $gray;
                $sum += $gray;
            }
        }

        imagedestroy($small);

        $mean = $sum / 64;
        $bits = '';

        foreach ($grays as $gray) {
            $bits .= $gray >= $mean ? '1' : '0';
        }

        $hex = '';

        for ($i = 0; $i < 64; $i += 4) {
            $hex .= dechex(bindec(substr($bits, $i, 4)));
        }

        return $hex;
    }

    /**
     * Dominant colour of an image file as #rrggbb, or null if unreadable.
     */
    public static function dominantColorFromPath(string $path): ?string
    {
        $image = self::loadImage($path);

        if (! $image) {
            return null;
        }

        $small = imagecreatetruecolor(32, 32);
        imagecopyresampled($small, $image, 0, 0, 0, 0, 32, 32, imagesx($image), imagesy($image));
        imagedestroy($image);

        $buckets = [];

        for ($y = 0; $y < 32; $y++) {
            for ($x = 0; $x < 32; $x++) {
                $rgb = imagecolorat($small, $x, $y);
                // Quantize to 4 bits per channel so near-identical
                // colours land in the same bucket.
                $key = ((($rgb >> 16) & 0xFF) >> 4).'-'.((($rgb >> 8) & 0xFF) >> 4).'-'.(($rgb & 0xFF) >> 4);
                $buckets[$key] = ($buckets[$key] ?? 0) + 1;
            }
        }

        imagedestroy($small);

        arsort($buckets);
        $top = (string) array_key_first($buckets);
        [$r, $g, $b] = array_map('intval', explode('-', $top));

        // Centre of the bucket, so the colour is representative.
        return sprintf('#%02x%02x%02x', $r * 16 + 8, $g * 16 + 8, $b * 16 + 8);
    }

    /**
     * Hamming distance between two 16-hex-char hashes (0-64).
     */
    public static function hammingDistance(string $a, string $b): int
    {
        $distance = 0;

        for ($i = 0; $i < 16; $i++) {
            $distance += substr_count(decbin(hexdec($a[$i]) ^ hexdec($b[$i])), '1');
        }

        return $distance;
    }

    /**
     * Hash similarity 0-1 (1 = identical image structure).
     */
    public static function hashSimilarity(string $a, string $b): float
    {
        return 1 - self::hammingDistance($a, $b) / 64;
    }

    /**
     * Colour similarity 0-1 from two #rrggbb strings (1 = same colour).
     */
    public static function colorSimilarity(string $a, string $b): float
    {
        [$r1, $g1, $b1] = sscanf($a, '#%02x%02x%02x');
        [$r2, $g2, $b2] = sscanf($b, '#%02x%02x%02x');

        $distance = sqrt((($r1 - $r2) ** 2 + ($g1 - $g2) ** 2 + ($b1 - $b2) ** 2) / 3);

        return max(0, 1 - $distance / 255);
    }

    /**
     * Combined match score 0-1 for a query hash/colour vs an offer.
     * Returns null when the offer has no hash to compare against.
     */
    public static function matchScore(?string $queryHash, ?string $queryColor, ?string $offerHash, ?string $offerColor): ?float
    {
        if (! $queryHash || ! $offerHash) {
            return null;
        }

        $score = 0.7 * self::hashSimilarity($queryHash, $offerHash);

        if ($queryColor && $offerColor) {
            $score += 0.3 * self::colorSimilarity($queryColor, $offerColor);
        } else {
            $score += 0.3;
        }

        return $score;
    }

    /**
     * Load an image file with GD, whatever its type (jpeg/png/webp/gif).
     */
    protected static function loadImage(string $path): mixed
    {
        if (! is_file($path)) {
            return null;
        }

        $info = @getimagesize($path);

        if ($info === false) {
            return null;
        }

        $image = match ($info['mime']) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
            'image/gif' => @imagecreatefromgif($path),
            default => null,
        };

        return $image ?: null;
    }
}
