<?php

namespace App\Enums\Parameter;

use App\Enums\Traits\WithRandom;

enum ParameterFilterTypeEnum: int
{
    use WithRandom;
    case INTEGER = 1;
    case SELECT = 2;
    case CHECKBOX = 3;

    public static function names(): array
    {
        return array_map('strtolower', array_column(self::cases(), 'name'));
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function combine(): array
    {
        return array_combine(self::names(), self::values());
    }

    public static function map(): array
    {
        return array_combine(self::values(), self::names());
    }

    public static function collection(): array
    {
        $result = [];
        foreach (self::map() as $value => $name) {
            $result[] = [
                'title' => $name,
                'value' => $value,
            ];
        }
        return $result;
    }

    public static function valuesAsString(): string
    {
        return implode(',', self::values());
    }
}
