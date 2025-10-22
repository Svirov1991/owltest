<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class DivisionUser extends Model
{
    use UsesTenantConnection;

    protected $table = 'division_user';
    protected $fillable = ['user_id', 'division_id'];

    public $timestamps = false;

    public function division(){
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
