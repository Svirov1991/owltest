<?php

namespace App\Policies;

use App\Models\User;

class WarehousePolicy extends BasePolicy
{
    public static function getPermissionPrefix(): string
    {
        return 'warehouse';
    }

}
