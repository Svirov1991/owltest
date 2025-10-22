<?php

namespace App\Models;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Spatie\Multitenancy\Models\Tenant as SpatieTenant;

class Tenant extends SpatieTenant
{
    protected $connection = 'landlord';
    protected $fillable = [ 'name', 'domain', 'database', 'updated_at', 'created_at' ];

    protected static function booted()
    {
        static::created(function (Tenant $tenant) {

            $dbName = 'tenant_' . $tenant->id;
            $tenant->update(['database' => $dbName]);
            DB::statement("CREATE DATABASE `{$tenant->database}`");

            $tenant->runMigrations();
        });
    }

    public function runMigrations()
    {
        $this->makeCurrent();

        Artisan::call('migrate', [
            '--path' => 'database/migrations/tenant',
            '--database' => 'tenant',
            '--force' => true,
        ]);

        $this->forgetCurrent();
    }

    public function company(){
        return $this->hasOne(Company::class);
    }
}
