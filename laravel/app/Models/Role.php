<?php
namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;
use Spatie\Permission\Exceptions\RoleAlreadyExists;
use Spatie\Permission\Guard;
use Spatie\Permission\Models\Role as SpatieRoleModel;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\App;
class Role extends SpatieRoleModel
{
    use UsesLandlordConnection;
    protected $guarded = [];

    protected static function booted()
    {
        static::addGlobalScope('tenant', function ($query) {
            if (App::runningInConsole() || !App::has('auth')) {
                return;
            }

            $companyId = Auth::user()?->company_id;
            if ( $companyId ) {
                $query->where(function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                });
            }

        });
    }

    public static function create(array $attributes = [])
    {
        $attributes['guard_name'] ??= Guard::getDefaultName(static::class);

        $params = ['name' => $attributes['name'], 'guard_name' => $attributes['guard_name'], 'company_id' => $attributes['company_id']];
        if (app(PermissionRegistrar::class)->teams) {
            $teamsKey = app(PermissionRegistrar::class)->teamsKey;

            if (array_key_exists($teamsKey, $attributes)) {
                $params[$teamsKey] = $attributes[$teamsKey];
            } else {
                $attributes[$teamsKey] = getPermissionsTeamId();
            }
        }
        if (static::findByParam($params)) {
            throw RoleAlreadyExists::create($attributes['name'], $attributes['guard_name']);
        }

        return static::query()->create($attributes);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

}
