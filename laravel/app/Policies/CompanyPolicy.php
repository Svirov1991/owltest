<?php

namespace App\Policies;

use App\Models\User;

class CompanyPolicy extends BasePolicy
{
    public static function getPermissionPrefix(): string
    {
        return 'company';
    }

    public function create(User $user): bool
    {
        if(isRoot()){
            return true;
        }

        return false;
    }

    public function delete(User $user): bool
    {
        if(isRoot() || isOwner()){
            return true;
        }
        return false;
    }

    public function restore(User $user): bool
    {
        if(isRoot() || isOwner()){
            return true;
        }
        return false;
    }

    public function forceDelete(User $user): bool
    {
        if(isRoot()){
            return true;
        }
        return false;
    }

}
