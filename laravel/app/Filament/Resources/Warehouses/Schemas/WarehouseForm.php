<?php

namespace App\Filament\Resources\Warehouses\Schemas;

use App\Filament\Resources\Warehouses\Resources\Zones\ZonesResource;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WarehouseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('code')
                    ->maxLength(255),
                TextInput::make('address')
                    ->maxLength(255),
                TextInput::make('city')
                    ->maxLength(255),
                Select::make('status')
                    ->options( array_combine(\App\Models\Warehouse::$statuses, \App\Models\Warehouse::$statuses) )
                    ->required(),
                Select::make('manager_id')
                    ->label('Manager')
                    ->options( User::all()->pluck('email', 'id') ),
            ]);
    }

}
