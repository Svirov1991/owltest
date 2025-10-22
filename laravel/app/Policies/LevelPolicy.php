<?php

namespace App\Policies;

use App\Models\User;

class LevelPolicy extends BasePolicy
{
    public static function getPermissionPrefix(): string
    {
        return 'level';
    }

}
