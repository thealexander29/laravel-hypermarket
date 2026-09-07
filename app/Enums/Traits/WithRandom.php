<?php

namespace App\Enums\Traits;

trait WithRandom
{
    public static function random(): self
    {
        $cases = self::cases();
        $index = array_rand($cases);
        return $cases[$index];
    }
}
