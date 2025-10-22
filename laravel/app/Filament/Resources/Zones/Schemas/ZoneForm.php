<?php

namespace App\Filament\Resources\Zones\Schemas;

use App\Models\Warehouse;
use App\Models\Zone;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ZoneForm
{
    public static function configure(Schema $schema): Schema
    {

        $warehouses = Warehouse::all();

        return $schema
            ->components([
                Select::make('warehouse_id')
                    ->options($warehouses->pluck('name', 'id')->toArray())
                    ->required()
                    ->default(fn () => request()->integer('warehouse_id'))
                    ->rules(function () use ($warehouses)  {
                        return [
                            'required',
                            function ($attribute, $value, $fail) use ($warehouses) {
                                $availableWarehouses = $warehouses->pluck('id')->toArray();
                                if(!in_array($value, $availableWarehouses)){
                                    $fail("Invalid warehouse");
                                }
                            }
                        ];
                    }),
                Select::make('status')->options(array_combine(Zone::$statuses, Zone::$statuses))->required(),
                TextInput::make('name')->nullable()->required(),
                TextInput::make('code')->nullable(),
                Select::make('type')->options(array_combine(Zone::$types, Zone::$types))->nullable(),
            ]);
    }
}
