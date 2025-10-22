<?php

namespace App\Policies;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class UserPolicy extends BasePolicy
{

    public static function getPermissionPrefix(): string
    {
        return 'user';
    }

}
