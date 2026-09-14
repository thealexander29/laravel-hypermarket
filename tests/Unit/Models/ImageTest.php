<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Image;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_image_is_model(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory()->create();
        $image = Image::factory()->create();
        $this->assertInstanceOf(Image::class, $image);
    }

    public function test_an_image_can_get_url_attribute(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory()->create();
        $image = Image::factory()->create();
        $this->assertEquals(url("storage/{$image->path}"), $image->url);
    }
}
