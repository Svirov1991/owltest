<?php

$rootName = 'root';

return [

    'models' => [

        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * Eloquent model should be used to retrieve your permissions. Of course, it
         * is often just the "Permission" model but you may use whatever you like.
         *
         * The model you want to use as a Permission model needs to implement the
         * `Spatie\Permission\Contracts\Permission` contract.
         */

        'permission' => \Spatie\Permission\Models\Permission::class,

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * Eloquent model should be used to retrieve your roles. Of course, it
         * is often just the "Role" model but you may use whatever you like.
         *
         * The model you want to use as a Role model needs to implement the
         * `Spatie\Permission\Contracts\Role` contract.
         */

        'role' => \Spatie\Permission\Models\Role::class,

    ],

    'table_names' => [

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your roles. We have chosen a basic
         * default value but you may easily change it to any table you like.
         */

        'roles' => 'roles',

        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * table should be used to retrieve your permissions. We have chosen a basic
         * default value but you may easily change it to any table you like.
         */

        'permissions' => 'permissions',

        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * table should be used to retrieve your models permissions. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'model_has_permissions' => 'model_has_permissions',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your models roles. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'model_has_roles' => 'model_has_roles',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your roles permissions. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'role_has_permissions' => 'role_has_permissions',
    ],

    'column_names' => [
        /*
         * Change this if you want to name the related pivots other than defaults
         */
        'role_pivot_key' => null, // default 'role_id',
        'permission_pivot_key' => null, // default 'permission_id',

        /*
         * Change this if you want to name the related model primary key other than
         * `model_id`.
         *
         * For example, this would be nice if your primary keys are all UUIDs. In
         * that case, name this `model_uuid`.
         */

        'model_morph_key' => 'model_id',

        /*
         * Change this if you want to use the teams feature and your related model's
         * foreign key is other than `team_id`.
         */

        'team_foreign_key' => 'team_id',
    ],

    /*
     * When set to true, the method for checking permissions will be registered on the gate.
     * Set this to false if you want to implement custom logic for checking permissions.
     */

    'register_permission_check_method' => true,

    /*
     * When set to true, Laravel\Octane\Events\OperationTerminated event listener will be registered
     * this will refresh permissions on every TickTerminated, TaskTerminated and RequestTerminated
     * NOTE: This should not be needed in most cases, but an Octane/Vapor combination benefited from it.
     */
    'register_octane_reset_listener' => false,

    /*
     * Events will fire when a role or permission is assigned/unassigned:
     * \Spatie\Permission\Events\RoleAttached
     * \Spatie\Permission\Events\RoleDetached
     * \Spatie\Permission\Events\PermissionAttached
     * \Spatie\Permission\Events\PermissionDetached
     *
     * To enable, set to true, and then create listeners to watch these events.
     */
    'events_enabled' => false,

    /*
     * Teams Feature.
     * When set to true the package implements teams using the 'team_foreign_key'.
     * If you want the migrations to register the 'team_foreign_key', you must
     * set this to true before doing the migration.
     * If you already did the migration then you must make a new migration to also
     * add 'team_foreign_key' to 'roles', 'model_has_roles', and 'model_has_permissions'
     * (view the latest version of this package's migration file)
     */

    'teams' => false,

    /*
     * The class to use to resolve the permissions team id
     */
    'team_resolver' => \Spatie\Permission\DefaultTeamResolver::class,

    /*
     * Passport Client Credentials Grant
     * When set to true the package will use Passports Client to check permissions
     */

    'use_passport_client_credentials' => false,

    /*
     * When set to true, the required permission names are added to exception messages.
     * This could be considered an information leak in some contexts, so the default
     * setting is false here for optimum safety.
     */

    'display_permission_in_exception' => false,

    /*
     * When set to true, the required role names are added to exception messages.
     * This could be considered an information leak in some contexts, so the default
     * setting is false here for optimum safety.
     */

    'display_role_in_exception' => false,

    /*
     * By default wildcard permission lookups are disabled.
     * See documentation to understand supported syntax.
     */

    'enable_wildcard_permission' => false,

    /*
     * The class to use for interpreting wildcard permissions.
     * If you need to modify delimiters, override the class and specify its name here.
     */
    // 'wildcard_permission' => Spatie\Permission\WildcardPermission::class,

    /* Cache-specific settings */

    'cache' => [

        /*
         * By default all permissions are cached for 24 hours to speed up performance.
         * When permissions or roles are updated the cache is flushed automatically.
         */

        'expiration_time' => \DateInterval::createFromDateString('24 hours'),

        /*
         * The cache key used to store all permissions.
         */

        'key' => 'spatie.permission.cache',

        /*
         * You may optionally indicate a specific cache driver to use for permission and
         * role caching using any of the `store` drivers listed in the cache.php config
         * file. Using 'default' here means to use the `default` set in cache.php.
         */

        'store' => 'default',
    ],

    'root-name' => $rootName,

    'default-permission' => [
        [ "name" => $rootName, "label" => "Root Permissions", 'is_public' => false ],

        // user
        ["name" => "user.viewAny", "label" => "View a list of users" ],
        ["name" => "user.viewYourOwn", "label" => "View a list of users in your division" ],
        ["name" => "user.create", "label" => "Create user"],
        ["name" => "user.update", "label" => "Update users"],
        ["name" => "user.delete", "label" => "Delete users"],

        // role
        ["name" => "role.viewAny", "label" => "View roles"],
        ["name" => "role.create", "label" => "Create role"],
        ["name" => "role.update", "label" => "Update roles"],
        ["name" => "role.delete", "label" => "Remove roles"],

        // company
        ["name" => "company.viewAny", "label" => "View list of companies"],
        ["name" => "company.view", "label" => "View company"],

        // division
        ["name" => "division.viewAny", "label" => "View any divisions"],
        ["name" => "division.viewYourOwn", "label" => "View a list of your divisions"],
        ["name" => "division.create", "label" => "Create division"],
        ["name" => "division.update", "label" => "Update division"],
        ["name" => "division.delete", "label" => "Delete division"],

        // warehouse
        ["name" => "warehouse.viewAny", "label" => "View warehouses list"],
        ["name" => "warehouse.viewYourOwn", "label" => "View a list of your warehouses"],
        ["name" => "warehouse.view", "label" => "View warehouse"],
        ["name" => "warehouse.create", "label" => "Create warehouse"],
        ["name" => "warehouse.update", "label" => "Update warehouse"],
        ["name" => "warehouse.delete", "label" => "Delete warehouse"],
        ["name" => "warehouse.restore", "label" => "Restore warehouse"],
        ["name" => "warehouse.forceDelete", "label" => "Force delete warehouse"],

        // zones
        ["name" => "zone.viewAny", "label" => "View zones list"],
        ["name" => "zone.viewYourOwn", "label" => "View a list of your zone"],
        ["name" => "zone.view", "label" => "View zone"],
        ["name" => "zone.create", "label" => "Create zone"],
        ["name" => "zone.update", "label" => "Update zone"],
        ["name" => "zone.delete", "label" => "Delete zone"],
        ["name" => "zone.restore", "label" => "Restore zone"],
        ["name" => "zone.forceDelete", "label" => "Force delete zone"],

        // sectors
        ["name" => "sector.viewAny", "label" => "View sectors list"],
        ["name" => "sector.viewYourOwn", "label" => "View a list of your sectors"],
        ["name" => "sector.view", "label" => "View sector"],
        ["name" => "sector.create", "label" => "Create sector"],
        ["name" => "sector.update", "label" => "Update sector"],
        ["name" => "sector.delete", "label" => "Delete sector"],
        ["name" => "sector.restore", "label" => "Restore sector"],
        ["name" => "sector.forceDelete", "label" => "Force delete sector"],

        // racks
        ["name" => "rack.viewAny", "label" => "View racks list"],
        ["name" => "rack.viewYourOwn", "label" => "View a list of your racks"],
        ["name" => "rack.view", "label" => "View rack"],
        ["name" => "rack.create", "label" => "Create rack"],
        ["name" => "rack.update", "label" => "Update rack"],
        ["name" => "rack.delete", "label" => "Delete rack"],
        ["name" => "rack.restore", "label" => "Restore rack"],
        ["name" => "rack.forceDelete", "label" => "Force delete rack"],

        // levels
        ["name" => "level.viewAny", "label" => "View levels list"],
        ["name" => "level.viewYourOwn", "label" => "View a list of your levels"],
        ["name" => "level.view", "label" => "View level"],
        ["name" => "level.create", "label" => "Create level"],
        ["name" => "level.update", "label" => "Update level"],
        ["name" => "level.delete", "label" => "Delete level"],
        ["name" => "level.restore", "label" => "Restore level"],
        ["name" => "level.forceDelete", "label" => "Force delete level"],

        // cells
        ["name" => "cell.viewAny", "label" => "View cells list"],
        ["name" => "cell.viewYourOwn", "label" => "View a list of your cells"],
        ["name" => "cell.view", "label" => "View cell"],
        ["name" => "cell.create", "label" => "Create cell"],
        ["name" => "cell.update", "label" => "Update cell"],
        ["name" => "cell.delete", "label" => "Delete cell"],
        ["name" => "cell.restore", "label" => "Restore cell"],
        ["name" => "cell.forceDelete", "label" => "Force delete cell"],

        // cellContents
        ["name" => "cellContent.viewAny", "label" => "View cell contents list"],
        ["name" => "cellContent.viewYourOwn", "label" => "View a list of your cell contents"],
        ["name" => "cellContent.view", "label" => "View cell content"],
        ["name" => "cellContent.create", "label" => "Create cell content"],
        ["name" => "cellContent.update", "label" => "Update cell content"],
        ["name" => "cellContent.delete", "label" => "Delete cell content"],
        ["name" => "cellContent.restore", "label" => "Restore cell content"],
        ["name" => "cellContent.forceDelete", "label" => "Force delete cell content"],
    ]
];
