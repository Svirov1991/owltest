<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Sector extends Model
{
    use UsesTenantConnection;
    use SoftDeletes;
    public const ACTIVE_STATUS = 'active';
    public const INACTIVE_STATUS = 'inactive';

    public static array $statuses = [ self::ACTIVE_STATUS, self::INACTIVE_STATUS ];

    protected $fillable = ['zone_id', 'name', 'code', 'status', 'sort_order'];

    protected static function booted()
    {
        static::addGlobalScope('user', function ($query) {
            $user = auth()?->user();
            if(!$user || isOwner() || isRoot() || $user->hasPermissionTo('sector.viewAny')) {
                return $query;
            }
            $userId = $user->id;
            return $query->where(function ($query) use ($userId) {
                $query
                    ->whereRelation('zone.warehouse.divisions.usersRelation', 'user_id', $userId)
                    ->orWhereRelation('zone.warehouse.divisions', 'manager_id', $userId)
                    ->orWhereRelation('zone.warehouse', 'manager_id', $userId);
            });
        });
    }

    public function zone(){
        return $this->belongsTo(Zone::class);
    }

    public function racks(){
        return $this->hasMany(Rack::class);
    }
}
