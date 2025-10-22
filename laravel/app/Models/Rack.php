<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Rack extends Model
{
    use UsesTenantConnection;
    use SoftDeletes;
    public const ACTIVE_STATUS = 'active';
    public const INACTIVE_STATUS = 'inactive';

    public static array $statuses = [ self::ACTIVE_STATUS, self::INACTIVE_STATUS ];

    protected $fillable = ['sector_id', 'number', 'levels_count', 'cells_per_level', 'status'];

    protected static function booted()
    {
        static::addGlobalScope('user', function ($query) {
            $user = auth()?->user();
            if(!$user || isOwner() || isRoot() || $user->hasPermissionTo('rack.viewAny')) {
                return $query;
            }
            $userId = $user->id;
            return $query->where(function ($query) use ($userId) {
                $query
                    ->whereRelation('sector.zone.warehouse.divisions.usersRelation', 'user_id', $userId)
                    ->orWhereRelation('sector.zone.warehouse.divisions', 'manager_id', $userId)
                    ->orWhereRelation('sector.zone.warehouse', 'manager_id', $userId);
            });
        });
    }

    public function sector(){
        return $this->belongsTo(Sector::class);
    }

    public function levels(){
        return $this->hasMany(Level::class);
    }
}
