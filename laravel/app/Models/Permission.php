<?php

namespace App\Models;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    use UsesLandlordConnection;
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean'
        ];
    }
}
