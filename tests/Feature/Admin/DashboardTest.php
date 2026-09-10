<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class DashboardTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    protected const string INDEX_URI = '/admin';

    public function test_a_dashboard_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
    }

    public function test_a_dashboard_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_dashboard_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertForbidden();
    }
}
