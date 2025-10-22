<?php

namespace App\Filament\Resources\Sectors\Schemas;

use App\Models\Warehouse;
use App\Models\Zone;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SectorForm
{
    public static function configure(Schema $schema): Schema
    {
        $zones = Zone::all();

        return $schema
            ->components([
                Select::make('zone_id')
                    ->options(
                        $zones->load('warehouse')->mapWithKeys(function ($zone) {
                            return [
                                $zone->id => "{$zone->name} ( {$zone->warehouse->name} )",
                            ];
                        })->toArray()
                    )
                    ->default(fn () => request()->integer('zone_id'))
                    ->required()
                    ->rules(function () use ($zones)  {
                        return [
                            'required',
                            function ($attribute, $value, $fail) use ($zones) {
                                $availableZones = $zones->pluck('id')->toArray();
                                if(!in_array($value, $availableZones)){
                                    $fail("Invalid zone");
                                }
                            }
                        ];
                    }),
                TextInput::make('name')->maxLength(100)->required(),
                TextInput::make('code')->maxLength(10)->nullable(),
                Select::make('status')->options(array_combine(\App\Models\Sector::$statuses, \App\Models\Sector::$statuses))->required(),
            ]);
    }
}
