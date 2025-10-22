<?php

namespace App\Policies;

class DivisionPolicy extends BasePolicy
{
    public static function getPermissionPrefix(): string
    {
        return 'division';
    }
}
