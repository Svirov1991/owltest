<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Filament\Traits\Helper;
use App\Models\Company;
use App\Models\Permission;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\GridDirection;

class RoleForm
{
    use Helper;

    public static function configure(Schema $schema): Schema
    {
        if (isRoot()) {
            $permissions = Permission::all();
        } else {
            $permissions = Permission::where('is_public', true)->get();
        }

        return $schema
            ->components([
                TextInput::make('label')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, ?string $state) {
                        $name = (!empty($state)) ? self::createName($state) : '';
                        $set('name', $name );
                    }),
                TextInput::make('name')
                    ->required()
                    ->regex('/^[A-Za-z0-9-_\. ]+$/')
                    ->validationAttribute('name'),
                Hidden::make('guard_name')->default('web'),
                Textarea::make('description')
                    ->columnSpanFull(),
                Select::make('company_id')
                    ->label('Company')
                    ->options(Company::pluck('name', 'id'))
                    ->visible(fn () => isRoot())
                    ->required(fn () => isRoot()),
                CheckboxList::make('permissions')
                    ->label('Permissions')
                    ->relationship('permissions' )
                    ->options($permissions->pluck('label', 'id')->toArray())
                    ->descriptions($permissions->pluck('description', 'id')->toArray())
                    ->rules(function () use ($permissions) {
                        return [
                            'nullable',
                            'array',
                            function ($attribute, $value, $fail) use ($permissions) {
                                foreach ($value as $permissionId) {
                                    if (! in_array( $permissionId, $permissions->pluck('id')->toArray())) {
                                        $fail("Invalid permission selected: {$permissionId}");
                                        return;
                                    }
                                }
                            },
                        ];
                    })
                    ->columns(3)
                    ->gridDirection(GridDirection::Row)
                    ->columnSpanFull(),
            ]);
    }
}
