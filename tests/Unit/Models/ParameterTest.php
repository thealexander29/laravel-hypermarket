<?php

namespace Tests\Unit\Models;

use App\Enums\Parameter\ParameterFilterTypeEnum;
use App\Models\Parameter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParameterTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_parameter_is_model(): void
    {
        $parameter = Parameter::factory()->create();
        $this->assertInstanceOf(Parameter::class, $parameter);
    }

    public function test_a_parameter_can_get_filter_type_title_attribute(): void
    {
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::INTEGER->value]);
        $this->assertEquals(strtolower(ParameterFilterTypeEnum::INTEGER->name), $parameter->filter_type_title);
    }
}
