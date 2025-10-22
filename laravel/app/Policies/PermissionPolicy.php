<?php

namespace App\Policies;

use App\Models\User;

class PermissionPolicy
{
    public function viewAny(User $user): bool
    {
        if(isRoot()){
            return true;
        }
        return false;
    }

    public function view(User $user): bool
    {
        if(isRoot()){
            return true;
        }
        return false;
    }

    public function create(User $user): bool
    {
        if(isRoot()){
            return true;
        }
        return false;
    }

    public function update(User $user): bool
    {
        if(isRoot()){
            return true;
        }
        return false;
    }

    public function delete(User $user): bool
    {
        if(isRoot()){
            return true;
        }
        return false;
    }

}
