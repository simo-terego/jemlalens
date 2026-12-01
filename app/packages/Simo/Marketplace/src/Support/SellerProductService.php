<?php

namespace Simo\Marketplace\Support;

use Illuminate\Http\UploadedFile;
use Simo\Marketplace\Models\Seller;
use Webkul\Product\Models\Product;
use Webkul\Product\Repositories\ProductRepository;

class SellerProductService
{
    /**
     * Longest side allowed for a seller-uploaded image. Bagisto core
     * re-encodes every product image to webp on store, so this only caps
     * the dimensions once, before core handles the file.
     */
    public const MAX_IMAGE_DIMENSION = 1600;

    /**
     * Product types a seller may create.
     */
    public const ALLOWED_TYPES = ['simple', 'booking'];

    /**
     * Create a seller product from prepared field values, with optional images.
     *
     * Fields: sku, name, price, status, short_description, description,
     * weight, categories (array of ids), quantity, url_key, special_price,
     * special_price_from, special_price_to, type (simple or booking).
     */
    public static function createProduct(Seller $seller, array $fields, array $uploadedFiles = []): Product
    {
        $productRepository = app(ProductRepository::class);

        $type = in_array($fields['type'] ?? 'simple', self::ALLOWED_TYPES, true)
            ? $fields['type']
            : 'simple';

        $product = $productRepository->create([
            'type' => $type,
            'attribute_family_id' => 1,
            'sku' => $fields['sku'],
        ]);

        $data = [
            'sku' => $fields['sku'],
            'name' => $fields['name'],
            'url_key' => $fields['url_key'] ?? $fields['sku'],
            'price' => $fields['price'],
            'special_price' => $fields['special_price'] ?? null,
            'special_price_from' => $fields['special_price_from'] ?? null,
            'special_price_to' => $fields['special_price_to'] ?? null,
            'status' => $fields['status'],
            'visible_individually' => 1,
            'guest_checkout' => 1,
            'short_description' => $fields['short_description'] ?? null,
            'description' => $fields['description'] ?? null,
            'meta_title' => $fields['name'],
            'meta_description' => $fields['short_description'] ?? null,
            'weight' => $fields['weight'] ?? 1,
            'categories' => $fields['categories'] ?? [],
            'channels' => [core()->getDefaultChannel()->id],
            'inventories' => [1 => (int) ($fields['quantity'] ?? 10)],
        ];

        if ($type === 'booking') {
            $data['booking'] = [
                'type' => 'default',
                'qty' => (int) ($fields['quantity'] ?? 10),
            ];
        }

        if ($uploadedFiles) {
            $data['images'] = ['files' => self::prepareUploadedImages($uploadedFiles)];
        }

        $productRepository->update($data, $product->id);

        $product->forceFill(['seller_id' => $seller->id])->save();

        Marketplace::reindexFlat();

        return $productRepository->find($product->id);
    }

    /**
     * Cap the dimensions of uploaded images, once, before core stores
     * them. Images already within the limit, and files GD cannot read,
     * are returned untouched; core still re-encodes every image to webp.
     */
    public static function prepareUploadedImages(array $files): array
    {
        if (! function_exists('imagecreatefromstring')) {
            return $files;
        }

        $prepared = [];

        foreach ($files as $key => $file) {
            $prepared[$key] = $file instanceof UploadedFile
                ? self::capImageDimensions($file)
                : $file;
        }

        return $prepared;
    }

    /**
     * Resize one uploaded image when its longest side exceeds the cap,
     * keeping its format. Returns the original file when no resize is
     * needed or the image cannot be processed.
     */
    protected static function capImageDimensions(UploadedFile $file): UploadedFile
    {
        $mime = $file->getMimeType();

        $format = match ($mime) {
            'image/jpeg' => 'jpeg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => null,
        };

        if (! $format) {
            return $file;
        }

        $source = @imagecreatefromstring($file->get());

        if (! $source) {
            return $file;
        }

        $width = imagesx($source);
        $height = imagesy($source);

        if ($width <= self::MAX_IMAGE_DIMENSION && $height <= self::MAX_IMAGE_DIMENSION) {
            imagedestroy($source);

            return $file;
        }

        $scale = self::MAX_IMAGE_DIMENSION / max($width, $height);
        $newWidth = (int) round($width * $scale);
        $newHeight = (int) round($height * $scale);

        $resized = imagecreatetruecolor($newWidth, $newHeight);

        if ($format !== 'jpeg') {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
        }

        imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($source);

        $base = tempnam(sys_get_temp_dir(), 'mp_img_');

        if ($base === false) {
            imagedestroy($resized);

            return $file;
        }

        unlink($base);

        $tempPath = $base.'.'.$format;

        $written = match ($format) {
            'jpeg' => imagejpeg($resized, $tempPath, 85),
            'png' => imagepng($resized, $tempPath, 6),
            'webp' => imagewebp($resized, $tempPath, 85),
        };

        imagedestroy($resized);

        if (! $written) {
            return $file;
        }

        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME).'.'.$format;

        return new UploadedFile($tempPath, $name, $mime, null, true);
    }
}
