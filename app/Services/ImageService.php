<?php

namespace App\Services;

use App\Models\Image;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    public static function storeBatch(Product $product, array $data): void
    {
        $images = $data['images'] ?? [];
        foreach ($images as $image) {
            $product->images()->create([
                'path' => Storage::disk('public')->put('/images', $image),
            ]);
        }
    }

    public static function deleteBatchByData(array $data): void
    {
        $imagesClear = $data['images_clear'] ?? [];
        foreach ($imagesClear as $imageId) {
            $image = Image::query()->find($imageId);
            self::delete($image);
        }
    }

    public static function deleteBatchByProduct(Product $product): void
    {
        foreach ($product->images as $image) {
            self::delete($image);
        }
    }

    public static function delete(Image $image): void
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();
    }
}
