<?php

namespace App\Models;

use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;
use Spatie\Permission\Models\Permission as SpatiePermission;

class TenantPermission extends SpatiePermission
{
    use UsesTenantConnection;
    protected $guarded = [];

}
