<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Multitenancy\Models\Tenant;
use App\Models\User; // если нужен User
use App\Tenant\CompanyTenantFinder; // твой класс для поиска тенанта

class RedirectToTenant
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user) {
            $tenant = \App\Models\Tenant::current();

            if ($tenant) {

                $currentHostWithPort = $request->getHost();
                $port = $request->getPort();
                if ($port) {
                    $currentHostWithPort .= ':' . $port;
                }

                $urlParts = parse_url(config('app.url'));
                $host = $urlParts['host'];
                $port = $urlParts['port'] ?? null;
                $domainWithPort = $port ? $host . ':' . $port : $host;

                $tenantHost = $tenant->domain . '.' . $domainWithPort;
                if ($currentHostWithPort !== $tenantHost) {
                    return redirect()->to(
                        $request->getScheme() . '://' . $tenantHost . $request->getRequestUri()
                    );
                }
            }
        }

        return $next($request);
    }
}
