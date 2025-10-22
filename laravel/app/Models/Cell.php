<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Cell extends Model
{
    use UsesTenantConnection;
    use SoftDeletes;
    public const AVAILABLE_STATUS = 'available';
    public const OCCUPIED_STATUS = 'occupied';
    public const RESERVED_STATUS = 'reserved';
    public const BLOCKED_STATUS = 'blocked';

    public static array $statuses = [ self::AVAILABLE_STATUS, self::OCCUPIED_STATUS, self::RESERVED_STATUS, self::BLOCKED_STATUS];

    protected $fillable = [
        'level_id',
        'number',
        'full_address',
        'barcode',
        'width',
        'height',
        'depth',
        'max_weight',
        'status',
        'current_weight',
        'parcels_count'
    ];

    protected static function booted()
    {
        static::addGlobalScope('user', function ($query) {
            $user = auth()?->user();
            if(!$user || isOwner() || isRoot() || $user->hasPermissionTo('cell.viewAny')) {
                return $query;
            }
            $userId = $user->id;
            return $query->where(function ($query) use ($userId) {
                $query
                    ->whereRelation('level.rack.sector.zone.warehouse.divisions.usersRelation', 'user_id', $userId)
                    ->orWhereRelation('level.rack.sector.zone.warehouse.divisions', 'manager_id', $userId)
                    ->orWhereRelation('level.rack.sector.zone.warehouse', 'manager_id', $userId);
            });
        });
    }

    public function level(){
        return $this->belongsTo(Level::class);
    }

    public function cellContents(){
        return $this->hasMany(CellContent::class);
    }
}
