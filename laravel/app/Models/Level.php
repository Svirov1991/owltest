<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Level extends Model
{
    use UsesTenantConnection;
    use SoftDeletes;
    public const ACTIVE_STATUS = 'active';
    public const INACTIVE_STATUS = 'inactive';

    public static array $statuses = [ self::ACTIVE_STATUS, self::INACTIVE_STATUS ];

    protected $fillable = ['rack_id', 'number', 'status'];

    protected static function booted()
    {
        static::addGlobalScope('user', function ($query) {
            $user = auth()?->user();
            if(!$user || isOwner() || isRoot() || $user->hasPermissionTo('level.viewAny')) {
                return $query;
            }
            $userId = $user->id;
            return $query->where(function ($query) use ($userId) {
                $query
                    ->whereRelation('rack.sector.zone.warehouse.divisions.usersRelation', 'user_id', $userId)
                    ->orWhereRelation('rack.sector.zone.warehouse.divisions', 'manager_id', $userId)
                    ->orWhereRelation('rack.sector.zone.warehouse', 'manager_id', $userId);
            });
        });
    }

    public function rack(){
        return $this->belongsTo(Rack::class);
    }

    public function cells(){
        return $this->hasMany(Cell::class);
    }
}
