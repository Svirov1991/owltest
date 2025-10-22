<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use SolutionForest\FilamentTree\Concern\ModelTree;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Division extends Model
{
    use UsesTenantConnection;
    use ModelTree;

    protected $fillable = ['name', 'description', 'type', 'code', 'parent_division_id', 'sort_order', 'manager_id'];

    public static array $statuses = ['branch', 'department', 'service_center'];

    protected $casts = [
        'parent_division_id' => 'integer'
    ];

    protected static function booted()
    {
        static::addGlobalScope('user', function ($query) {
            $user = auth()?->user();
            if(!$user || isOwner() || isRoot() || $user->hasPermissionTo('division.viewAny')) {
                return $query;
            }
            $userId = $user->id;
            return $query->where(function ($q) use ($userId) {
                $q->where('manager_id', $userId)->orWhereHas('usersRelation', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
            });
        });
    }

    public function usersRelation()
    {
        return $this->hasMany(DivisionUser::class, 'division_id');
    }

    public function getUsersAttribute()
    {
        $userIds = $this->usersRelation()->pluck('user_id');

        return \App\Models\User::whereIn('id', $userIds)->get();
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_division_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_division_id')->orderBy('sort_order');
    }

    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class);
    }

}
