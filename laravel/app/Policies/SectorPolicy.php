<?php

namespace App\Policies;

use App\Models\User;

class SectorPolicy extends BasePolicy
{
    public static function getPermissionPrefix(): string
    {
        return 'sector';
    }

}
