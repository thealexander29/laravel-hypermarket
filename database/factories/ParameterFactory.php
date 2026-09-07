<?php

namespace Database\Factories;

use App\Enums\Parameter\ParameterFilterTypeEnum;
use App\Models\Parameter;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Parameter>
 */
class ParameterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'        => $this->faker->word,
            'label'        => $this->faker->word,
            'filter_type'  => ParameterFilterTypeEnum::random()->value,
            'is_show_card' => $this->faker->boolean,
        ];
    }
}
