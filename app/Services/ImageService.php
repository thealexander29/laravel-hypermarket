<?php

namespace App\Services;

use App\Models\Image;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public static function storeBatch(Product $product, array $data): void
    {
        foreach ($data['images'] as $image) {
            $product->images()->create([
                'path' => Storage::disk('public')->put('/images', $image),
            ]);
        }
    }

    public static function deleteBatch(array $data): void
    {
        foreach ($data['images_clear'] as $imageId) {
            $image = Image::query()->find($imageId);
            ImageService::delete($image);
        }
    }

    public static function delete(Image $image): void
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();
    }

    public static function replicateBatch(Product $product, Product $cloneProduct): void
    {
        foreach ($product->images as $image) {
            $cloneImagePath = Str::replace('images/', 'replicate/images/', $image->path);
            Storage::disk('public')->copy($image->path, $cloneImagePath);
            $cloneImage = $image->replicate();
            $cloneImage->product_id = $cloneProduct->id;
            $cloneImage->path = $cloneImagePath;
            $cloneImage->push();
        }
    }
}
