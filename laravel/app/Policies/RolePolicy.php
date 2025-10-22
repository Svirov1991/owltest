<?php

namespace App\Policies;

class RolePolicy extends BasePolicy
{
    public static function getPermissionPrefix(): string
    {
        return 'role';
    }
}
