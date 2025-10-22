<?php

namespace App\Filament\Resources\Permissions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Gate;

class PermissionsForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->required()
                    ->columnSpan(3),
                Toggle::make('is_default')
                    ->label('Default permission')
                    ->default(true)
                    ->reactive()
                    ->inline(false)
                    ->dehydrated(false)
                    ->afterStateUpdated(function (Set $set, Get $get, $state) {
                        if( $state ){
                            $model = $get('model');
                            $action = $get('action');
                            if(!empty($model) || !empty($action)){
                                $set('name', $model . '.' .$action);
                            }
                        }
                    })->columnSpan(1),

                TextInput::make('name')
                    ->required()
                    ->unique('permissions', 'name')
                    ->disabled(fn ($get) => $get('is_default'))
                    ->dehydrated()
                    ->regex('/^[A-Za-z0-9_\.]+$/')
                    ->columnSpan(2),

                Select::make('model')
                    ->options(self::models())
                    ->hidden(fn ($get) => !$get('is_default'))
                    ->required(fn ($get) => $get('is_default'))
                    ->reactive()
                    ->afterStateUpdated(
                        function (Set $set, Get $get, $state, $old) {
                            $set('name', $state . '.' .$get('action'));
                        }
                    )
                    ->dehydrated(false)
                    ->columnSpan(3),

                Select::make('action')
                    ->options(function (Get $get) {
                        $options =[
                            'viewAny' => 'View Any',
                            'view' => 'View',
                            'create' => 'Create',
                            'update' => 'Update',
                            'delete' => 'Delete',
                        ];
                        if (in_array($get('model'), ['warehouse', 'zone', 'sector', 'rack', 'level', 'cell', 'cellContent'])) {
                            $options['viewYourOwn'] = 'View Your Own';
                            $options['restore'] = 'Restore';
                            $options['forceDelete'] = 'Force Delete';
                        }
                        if($get('model') === 'company'){
                            $options = [
                                'viewAny' => 'View Any',
                                'view' => 'View',
                            ];
                        }
                        return $options;
                    })
                    ->hidden(fn ($get) => !$get('is_default'))
                    ->required(fn ($get) => $get('is_default'))
                    ->reactive()
                    ->afterStateUpdated(
                        function (Set $set, Get $get, $state, $old) {
                            $set('name', $get('model') . '.'  . $state);
                        }
                    )
                    ->dehydrated(false)
                    ->columnSpan(3),
                Textarea::make('description')
                ->columnSpanFull()

            ])->columns(6);
    }

    public static function models():array
    {
        $policies = Gate::policies();
        $models = [];
        foreach ($policies as $model => $policy) {
            if (method_exists($policy, 'getPermissionPrefix')) {
                $models[$policy::getPermissionPrefix()] = "{$model} ( $policy )";
            }
        }

        return $models;
    }
}
