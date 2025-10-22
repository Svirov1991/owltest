<?php

namespace App\Filament\Resources\Companies\Schemas;

use App\Models\Tenant;
use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Str;
class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        $isCreating = $schema->getOperation() === 'create';
        $additionalFields = [];
        if ($isCreating) {
            $additionalFields[] = Fieldset::make('Tenant')
                ->relationship('tenant')
                ->schema([
                    TextInput::make('domain')
                        ->required()
                        ->label('Subdomain')
                        ->rules([
                            'required',
                            'string',
                            'regex:/^(?!-)[A-Za-z0-9-]{1,63}(?<!-)$/',
                            'unique:tenants,domain',
                        ])
                        ->live()
                        ->afterStateUpdated(function (Set $set, ?string $state) {
                            $db = Str::lower($state);
                            $db = preg_replace('/[\s-]+/', '_', $db);
                            $db = preg_replace('/[^a-z0-9_]/', '', $db);
                            $db = substr($db, 0, 64);
                            $set('database', $db );
                        })
                        ->helperText('Only lowercase letters, numbers, and hyphens are allowed. Cannot start or end with a hyphen.')
                        ->maxLength(63)->columnSpanFull(),
                    TextInput::make('database')
                        ->label('Database')
                        ->required()
                        ->rules([
                            'required',
                            'string',
                            'regex:/^[A-Za-z0-9_]+$/',
                            'max:63',
                            'unique:tenants,database',
                        ])
                        ->maxLength(63)
                        ->columnSpanFull(),
                    TextInput::make('name')
                        ->label('Name')
                        ->maxLength(63)->columnSpanFull(),
                ]);
            $additionalFields[] = Section::make('Owner')
                ->schema([
                    Toggle::make('new_owner')
                        ->live()
                        ->inline(false)
                        ->default(true)
                        ->nullable(),
                    Select::make('owner_id')
                        ->label('Owner')
                        ->options(User::get()->pluck('email', 'id'))
                        ->hidden(fn($get) => $get('new_owner'))
                        ->rules([
                            'required',
                            function ($attribute, $value, $fail) {
                                $users = User::get()->pluck('email', 'id')->toArray();
                                return in_array($value, $users);
                            },
                        ])
                        ->required(),
                    Fieldset::make()
                        ->schema([
                            TextInput::make('user.name')->required(),
                            TextInput::make('user.email')->email()->rules(['unique:users,email'])->required(),
                            TextInput::make('user.password')->password()->required(),
                        ])
                        ->hidden(fn($get) => !$get('new_owner')),
                ]);
        } else {
            $additionalFields[] = Fieldset::make('Tenant')
                ->relationship('tenant')
                ->schema([
                    TextEntry::make('database'),
                ]);
            $additionalFields[] = Select::make('owner_id')
                ->label('Owner')
                ->options(User::get()->pluck('email', 'id'))
                ->rules([
                    'required',
                    function ($attribute, $value, $fail) {
                        $users = User::get()->pluck('email', 'id')->toArray();
                        return in_array($value, $users);
                    },
                ])
                ->required();
        }

        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('name')->required(),
                        TextInput::make('short_name')->nullable(),
                        TextInput::make('edrpou')->maxLength(12)->nullable(),
                        TextInput::make('ipn')->maxLength(12)->nullable(),
                    ]),
                Section::make()
                    ->schema([
                        FileUpload::make('logo')->image()->directory('logos')->nullable(),
                        TextInput::make('phone')->tel()->nullable(),

                    ]),
                TextInput::make('email')->email()->nullable(),
                TextInput::make('site')->url()->nullable(),
                TextInput::make('legal_address')->nullable()->columnSpanFull(),
                TextInput::make('actual_address')->nullable()->columnSpanFull(),
                ...$additionalFields,
            ]);
    }
}
