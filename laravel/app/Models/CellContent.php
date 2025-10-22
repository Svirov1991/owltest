<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class CellContent extends Model
{
    use UsesTenantConnection;

    protected $fillable = ['cell_id', 'placed_at', 'placed_by_user_id', 'weight'];

    public function cell()
    {
        return $this->belongsTo(Cell::class);
    }

    public function getPlacedByUserAttribute()
    {
        if (!$this->placed_by_user_id) {
            return null;
        }

        return \App\Models\User::where('id', $this->placed_by_user_id)->first();

    }
}
