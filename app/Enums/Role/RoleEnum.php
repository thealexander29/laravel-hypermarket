<?php

namespace App\Enums\Role;

use App\Enums\Traits\WithRandom;

enum RoleEnum: string
{
    use WithRandom;
    case ADMIN = 'admin';
}
