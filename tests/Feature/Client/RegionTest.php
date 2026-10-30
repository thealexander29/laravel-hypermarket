<?php

namespace Tests\Feature\Client;

use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class RegionTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    protected const string SEARCH_URI = '/regions';
    protected const string SAVE_URI_TEMPLATE = '/regions/{id}';

    protected function getSearchUri(): string
    {
        return self::SEARCH_URI;
    }

    protected function getSaveUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::SAVE_URI_TEMPLATE);
    }

    public function test_a_region_search_can_be_viewed_by_user(): void
    {
        $this->withoutExceptionHandling();
        $region1 = Region::factory()->create(['region' => 'search1', 'city' => 'test1', 'sort' => 3]);
        $region2 = Region::factory()->create(['region' => 'search2', 'city' => 'test2', 'sort' => 1]);
        $region3 = Region::factory()->create(['region' => 'test3', 'city' => 'search3', 'sort' => 2]);
        $region4 = Region::factory()->create(['region' => 'test4', 'city' => 'query4', 'sort' => 1]);
        $data = [
            'query' => 'search',
        ];
        $response = $this->actingAsUser()->postJson($this->getSearchUri(), $data);
        $response->assertOk();
        $response->assertSeeHtml($region1->region);
        $response->assertSeeHtml($region2->region);
        $response->assertSeeHtml($region3->region);
        $response->assertDontSeeHtml($region4->region);
        $regions = Region::query()->whereAny([
            'region',
            'city',
        ], 'like', "%{$data['query']}%")->orderBy('sort')->get();
        $jsonRegions = $regions->map(fn ($region) => [
            'city'        => $region->city,
            'id'          => $region->id,
            'region'      => $region->region,
        ])->toArray();
        $response->assertJsonFragment([
            'regions' => $jsonRegions,
        ]);
    }

    public function test_a_region_search_cannot_be_viewed_by_guest(): void
    {
        $data = [
            'query' => 'search',
        ];
        $response = $this->postJson($this->getSearchUri(), $data);
        $response->assertUnauthorized();
    }

    public function test_a_region_search_with_empty_regions_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'query' => 'search',
        ];
        $response = $this->actingAsUser()->postJson($this->getSearchUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment([
            'regions' => [],
        ]);
    }

    public function test_a_region_search_with_empty_data_cannot_be_viewed(): void
    {
        $response = $this->actingAsUser()->postJson($this->getSearchUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'query',
        ]);
    }

    public function test_a_region_search_with_empty_query_cannot_be_viewed(): void
    {
        $data = [
            'query' => '',
        ];
        $response = $this->actingAsUser()->postJson($this->getSearchUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('query');
    }

    public function test_a_region_search_with_invalid_type_of_query_cannot_be_viewed(): void
    {
        $data = [
            'query' => 123,
        ];
        $response = $this->actingAsUser()->postJson($this->getSearchUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('query');
    }

    public function test_a_region_search_with_invalid_value_of_query_cannot_be_viewed(): void
    {
        $data = [
            'query' => 'a',
        ];
        $response = $this->actingAsUser()->postJson($this->getSearchUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('query');
    }

    public function test_a_region_can_be_saved_by_user(): void
    {
        $this->withoutExceptionHandling();
        $region = Region::factory()->create();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->postJson($this->getSaveUri($region->id));
        $response->assertOk();
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($region->id, $updatedUser->region_id);
    }

    public function test_a_region_cannot_be_saved_by_guest(): void
    {
        $region = Region::factory()->create();
        $response = $this->postJson($this->getSaveUri($region->id));
        $response->assertUnauthorized();
    }

    public function test_a_region_with_invalid_type_of_id_cannot_be_saved(): void
    {
        $response = $this->actingAsUser()->postJson($this->getSaveUri('test'));
        $response->assertNotFound();
    }

    public function test_a_region_with_invalid_value_of_id_cannot_be_saved(): void
    {
        $response = $this->actingAsUser()->postJson($this->getSaveUri(10));
        $response->assertNotFound();
    }
}
