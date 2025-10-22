<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Warehouse extends Model
{
    use UsesTenantConnection;
    use SoftDeletes;

    public const ACTIVE_STATUS = 'active';
    public const INACTIVE_STATUS = 'inactive';

    public static array $statuses = [ self::ACTIVE_STATUS, self::INACTIVE_STATUS ];

    protected $fillable = ['company_id', 'name', 'code', 'address', 'city', 'state', 'status', 'manager_id'];

    protected static function booted()
    {
        static::addGlobalScope('user', function ($query) {
            $user = auth()?->user();
            if(!$user || isOwner() || isRoot() || $user->hasPermissionTo('warehouse.viewAny')) {
                return $query;
            }
            $userId = $user->id;
            return $query->where(function ($query) use ($userId) {
                $query
                    ->whereRelation('divisions.usersRelation', 'user_id', $userId)
                    ->orWhereRelation('divisions', 'manager_id', $userId)
                    ->orWhere('manager_id', $userId);
            });
        });
    }

    public function getManagerAttribute()
    {
        if(!$this->manager_id){
            return null;
        }
        return User::find($this->manager_id);
    }

    public function zones(){
        return $this->hasMany(Zone::class);
    }

    public function divisions(){
        return $this->belongsToMany(Division::class);
    }

}
