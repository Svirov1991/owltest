<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{

    protected $policies = [
        \App\Models\Company::class => \App\Policies\CompanyPolicy::class,

        \App\Models\User::class => \App\Policies\UserPolicy::class,
        \App\Models\Role::class => \App\Policies\RolePolicy::class,
        \App\Models\Division::class => \App\Policies\DivisionPolicy::class,
        \App\Models\Warehouse::class => \App\Policies\WarehousePolicy::class,

        \App\Models\Zone::class => \App\Policies\ZonePolicy::class,
        \App\Models\Sector::class => \App\Policies\SectorPolicy::class,
        \App\Models\Rack::class => \App\Policies\RackPolicy::class,
        \App\Models\Level::class => \App\Policies\LevelPolicy::class,
        \App\Models\Cell::class => \App\Policies\CellPolicy::class,
        \App\Models\CellContent::class => \App\Policies\CellContent::class,

        //\App\Models\Permission::class => \App\Policies\PermissionPolicy::class,
    ];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
