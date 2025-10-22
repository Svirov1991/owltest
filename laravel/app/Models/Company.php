<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

class Company extends Model
{
    use UsesLandlordConnection;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'short_name',
        'edrpou',
        'ipn',
        'legal_address',
        'actual_address',
        'phone',
        'email',
        'site',
        'logo',
        'tenant_id',
        'owner_id'
    ];

    public function tenant(){
        return $this->belongsTo(Tenant::class);
    }

    protected static function booted()
    {
        static::addGlobalScope('tenant', function ($query) {

            if (App::runningInConsole() || !App::has('auth') || isRoot()) {
                return;
            }

            $user = auth()?->user();
            $query->where(function ($q) use ($user) {
                $q->where('owner_id', $user->id);
                if ($user->company_id) {
                    $q->orWhere('id', $user->company_id);
                }
            });

        });
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
