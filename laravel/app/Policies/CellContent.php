<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class CellContent extends BasePolicy
{
    public static function getPermissionPrefix(): string
    {
        return 'cellContent';
    }

}
