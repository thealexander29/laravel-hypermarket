<?php

namespace Tests\Feature\Client;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class HomeTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    protected const string INDEX_URI = '/';

    public function test_a_dashboard_index_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->get($this->getIndexUri());
        $response->assertOk();
    }
}
