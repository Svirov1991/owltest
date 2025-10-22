<?php
namespace App\Policies;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
abstract class BasePolicy
{

    use HandlesAuthorization;

    abstract public static function getPermissionPrefix(): string;

    public function viewAny(User $user): bool
    {
        if($this->isAdminAccessAvailable() || isOwner()){
            return true;
        }

        return $user->can(static::getPermissionPrefix() . ".viewAny") ||
            $user->can(static::getPermissionPrefix() . ".viewYourOwn");
    }

    public function view(User $user): bool
    {
        if($this->isAdminAccessAvailable() || isOwner()){
            return true;
        }
        return $user->can(static::getPermissionPrefix() . ".view");
    }

    public function create(User $user): bool
    {
        if($this->isAdminAccessAvailable() || isOwner()){
            return true;
        }
        return $user->can(static::getPermissionPrefix() . ".create");
    }

    public function update(User $user): bool
    {
        if($this->isAdminAccessAvailable() || isOwner()){
            return true;
        }
        return $user->can(static::getPermissionPrefix() . ".update");
    }

    public function delete(User $user): bool
    {
        if($this->isAdminAccessAvailable() || isOwner()){
            return true;
        }
        return $user->can(static::getPermissionPrefix() . ".delete");
    }

    public function restore(User $user): bool
    {
        if($this->isAdminAccessAvailable() || isOwner()){
            return true;
        }
        return $user->can(static::getPermissionPrefix() . ".restore");
    }

    public function forceDelete(User $user): bool
    {
        if($this->isAdminAccessAvailable() || isOwner()){
            return true;
        }

        return $user->can(static::getPermissionPrefix() . ".forceDelete");
    }

    protected function isAdminAccessAvailable(): bool
    {
        $policies = Gate::policies();

        if (!isRoot()){
            return false;
        }

        $model = Arr::first(array_keys($policies), fn($model) => $policies[$model] === $this::class);
        if (
            $model &&
            (new $model)->getConnectionName() === config('multitenancy.tenant_database_connection_name') &&
            !Tenant::current()
        ) {
            return false;
        }

        return true;

    }

}
