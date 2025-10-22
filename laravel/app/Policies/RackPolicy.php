<?php

namespace App\Policies;

use App\Models\User;

class RackPolicy extends BasePolicy
{
    public static function getPermissionPrefix(): string
    {
        return 'rack';
    }

}
