<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Services\ImageService;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;

class ImageController extends Controller
{
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Image $image): JsonResponse
    {
        ImageService::delete($image);
        return response()->json([
            'message' => 'Success',
        ]);
    }
}
