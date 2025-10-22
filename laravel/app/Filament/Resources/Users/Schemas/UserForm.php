<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\GridDirection;
use Illuminate\Validation\Rule;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {

        if(isRoot()){
            $permissions = Permission::all();
        }else{
            $permissions = Permission::where('is_public', true)->get();
        }

        $roles = Role::all();
        $company = [];
        if (isRoot()) {
            $companies = Company::withoutGlobalScope('tenant')->pluck('name', 'id')->toArray();
            $company[] = Select::make('company_id')
                ->label('Company')
                ->options(function () use ($companies) {
                    return $companies;
                })
                ->live()
                ->rules([
                        'exists:companies,id'
                    ]
                )
                ->default(function (){
                    $defaultCompanyId = auth()->user()->company_id;
                    if($defaultCompanyId){
                        return $defaultCompanyId;
                    }
                    return null;
                });
        }
        return $schema
            ->components([
                Tabs::make('Tabs')
                    ->tabs([
                        Tab::make('User')
                            ->schema([
                                Section::make()
                                    ->schema([
                                        TextInput::make('name')->required()->maxLength(255),
                                        TextInput::make('last_name')->required(false)->maxLength(50),
                                        TextInput::make('patronymic')->required(false)->maxLength(50),
                                        DatePicker::make('birth_date')->required(false),
                                        Select::make('gender')->nullable()->options( [
                                            User::GENDER_MALE => 'Чоловік',
                                            User::GENDER_FEMALE => 'Жінка',
                                        ]),
                                    ]),
                                Section::make()
                                    ->schema([
                                        ...$company,
                                        FileUpload::make('photo')->image()->directory('users')->nullable(),
                                        TextInput::make('email')
                                            ->required()
                                            ->email()
                                            ->rules(fn ($record) => [
                                                'email',
                                                Rule::unique('users', 'email')->ignore($record?->id),
                                            ])
                                            ->maxLength(255),

                                    ]),
                                Repeater::make('phones')
                                    ->schema([
                                        TextInput::make('phone')->maxLength(50)->columnSpan(1)->required(),
                                        TextInput::make('description')->required()->columnSpan(1)->maxLength(50),
                                    ])
                                    ->nullable()
                                    ->columns(2)
                                    ->columnSpanFull(),
                                DateTimePicker::make('email_verified_at')
                                    ->label('Email address verified at')
                                    ->format('Y-m-d H:i:s'),
                                TextInput::make('password')
                                    ->label('New password')
                                    ->password()
                                    ->revealable()
                                    ->required(fn ($livewire, $component) => $component->getRecord() === null)
                                    ->rules(function ($livewire, $component) {
                                        $isCreate = $component->getRecord() === null;
                                        return [
                                            $isCreate ? 'required' : 'nullable',
                                            'string',
                                            'min:5',
                                            'max:50',
                                        ];
                                    })
                                    ->maxLength(50),
                            ])->columns(2),
                        Tab::make('Roles')
                            ->schema([
                                CheckboxList::make('roles')
                                    ->relationship('roles' )
                                    ->options(function (callable $get) use ($roles) {
                                        if(isRoot()){
                                            $companyId = $get('company_id');
                                            if (! $companyId) {
                                                return [];
                                            }

                                            return \App\Models\Role::withoutGlobalScope('tenant')
                                                ->where('company_id', $companyId)
                                                ->pluck('label', 'id');
                                        }else{
                                            return $roles->pluck('label', 'id')->toArray();
                                        }
                                    })
                                    ->descriptions(function (callable $get) use ($roles) {
                                        if(isRoot()){
                                            $companyId = $get('company_id');
                                            if (! $companyId) {
                                                return [];
                                            }

                                            return \App\Models\Role::withoutGlobalScope('tenant')
                                                ->where('company_id', $companyId)
                                                ->pluck('description', 'id');
                                        }else{
                                            return $roles->pluck('description', 'id')->toArray();
                                        }
                                    })
                                    ->reactive()
                                    ->rules(function (callable $get)  use ($roles) {
                                        return [
                                            'nullable',
                                            'array',
                                            function ($attribute, $value, $fail) use ($get, $roles) {

                                                if(isRoot()){
                                                    $companyId = $get('company_id');
                                                    if (! $companyId) {
                                                        return;
                                                    }
                                                    $allowedIds = Role::withoutGlobalScope('tenant')
                                                        ->where('company_id', $companyId)
                                                        ->pluck('id')
                                                        ->toArray();
                                                }else{
                                                    $allowedIds = $roles->pluck('id')->toArray();
                                                }

                                                foreach ($value as $roleId) {
                                                    if (! in_array( $roleId, $allowedIds)) {
                                                        $fail("Invalid role selected: {$roleId}");
                                                        return;
                                                    }
                                                }
                                            },
                                        ];
                                    })
                                    ->columns(3)
                                    ->gridDirection(GridDirection::Row)
                            ]),
                        Tab::make('Individual permissions')
                            ->schema([
                                CheckboxList::make('permissions')
                                    ->label('Permissions')
                                    ->relationship('permissions' )
                                    ->options($permissions->pluck('label', 'id')->toArray())
                                    ->rules(function () use ($permissions) {
                                        return [
                                            'nullable',
                                            'array',
                                            function ($attribute, $value, $fail) use ($permissions) {
                                                foreach ($value as $permissionId) {
                                                    if (!in_array($permissionId, $permissions->pluck('id')->toArray())) {
                                                        $fail("Invalid permission selected: {$permissionId}");
                                                        return;
                                                    }
                                                }
                                            },
                                        ];
                                    })
                                    ->descriptions($permissions->pluck('description', 'id')->toArray())
                                    ->columns(3)
                                    ->gridDirection(GridDirection::Row)
                                    ->columnSpanFull(),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }
}
