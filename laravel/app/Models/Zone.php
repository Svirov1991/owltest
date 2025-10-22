<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Zone extends Model
{
    use UsesTenantConnection;
    use SoftDeletes;
    public const ACTIVE_STATUS = 'active';
    public const INACTIVE_STATUS = 'inactive';

    public static array $statuses = [ self::ACTIVE_STATUS, self::INACTIVE_STATUS ];

    public const RECEIVING_TYPE = 'receiving';
    public const STORAGE_TYPE = 'storage';
    public const SHIPPING_TYPE = 'shipping';
    public const RETURN_TYPE = 'return';

    public static array $types = [ self::RECEIVING_TYPE, self::STORAGE_TYPE, self::SHIPPING_TYPE, self::RETURN_TYPE ];

    protected $fillable = ['warehouse_id', 'name', 'code', 'type', 'status', 'sort_order'];

    protected static function booted()
    {
        static::addGlobalScope('user', function ($query) {
            $user = auth()?->user();
            if(!$user || isOwner() || isRoot() || $user->hasPermissionTo('zone.viewAny')) {
                return $query;
            }
            $userId = $user->id;
            return $query->where(function ($query) use ($userId) {
                $query
                    ->whereRelation('warehouse.divisions.usersRelation', 'user_id', $userId)
                    ->orWhereRelation('warehouse.divisions', 'manager_id', $userId)
                    ->orWhereRelation('warehouse', 'manager_id', $userId);
            });
        });
    }

    public function warehouse(){
        return $this->belongsTo(Warehouse::class);
    }

    public function sectors(){
        return $this->hasMany(Sector::class);
    }

}
