<?php

namespace App\Providers;

use App\Models\Tenant;
use App\Multitenancy\TenantFinder\CompanyTenantFinder;
use Filament\Facades\Filament;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Filament::serving(function () {
            if ($user = auth()->user()) {
                $tenant = (new CompanyTenantFinder())->findForRequest(request());
                if ($tenant instanceof Tenant) {
                    $tenant->makeCurrent();
                    config()->set('app.name', config('app.name') . ' - ' .  $tenant->company?->name);
                }
            }
        });
    }
}
