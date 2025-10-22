<?php

namespace App\Multitenancy\TenantFinder;

use Spatie\Multitenancy\Contracts\IsTenant;
use Spatie\Multitenancy\TenantFinder\TenantFinder;

class CompanyTenantFinder extends TenantFinder
{
    public function findForRequest($request): ?IsTenant
    {
        $tenant = $request->user()?->company?->tenant;

        if (! $tenant) {
            return null;
        }

        return $tenant;
    }
}
