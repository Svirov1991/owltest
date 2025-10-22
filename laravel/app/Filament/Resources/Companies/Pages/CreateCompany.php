<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

class CreateCompany extends CreateRecord
{
    protected static string $resource = CompanyResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {

        if ( $data['new_owner']) {
            $user = User::create([
                'name' => $data['user']['name'],
                'email' => $data['user']['email'],
                'password' => Hash::make($data['user']['password']),
            ]);
            $data['owner_id'] = $user->id;
        }

        unset($data['tenant']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $companyId = $this->record->id;
        $user = $this->record->owner;

        $newOwner = ($this->data['new_owner']) ? true : false;
        if ($newOwner) {
            $user->update(['company_id' => $companyId]);
        }

        $roles = config('default-roles');

        foreach ($roles as $role) {
            $newRole = Role::create([
                'name' => $role['name'],
                'label' => $role['label'],
                'company_id' => $companyId,
                'guard_name' => 'web'
            ]);
            $permissions = Permission::whereIn('name', $role['permissions'])->get()->pluck('name')->toArray();
            $newRole->syncPermissions($permissions);
        }

    }
}
