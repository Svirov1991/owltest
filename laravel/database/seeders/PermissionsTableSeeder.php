<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = config('permission.default-permission');
        foreach ($permissions as $permission) {
            $permission['guard_name'] = 'web';
            if(!isset($permission['is_public'])){
                $permission['is_public'] = true;
            }
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }
    }
}
