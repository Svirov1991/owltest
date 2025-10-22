<?php

namespace App\Filament\Resources\Levels\Schemas;

use App\Models\Rack;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LevelForm
{
    public static function configure(Schema $schema): Schema
    {
        $racks = Rack::all();
        return $schema
            ->components([
                Select::make('rack_id')
                    ->options(
                        $racks->load('sector.zone.warehouse')->mapWithKeys(function ($rack) {
                            return [
                                $rack->id => "Rack - {$rack->number} ( {$rack->sector->name} -> {$rack->sector->zone->name} -> {$rack->sector->zone->warehouse->name} )",
                            ];
                        })->toArray()
                    )
                    ->default(fn () => request()->integer('rack_id'))
                    ->rules(function () use ($racks)  {
                        return [
                            'required',
                            function ($attribute, $value, $fail) use ($racks) {
                                $availableRacks = $racks->pluck('id')->toArray();
                                if(!in_array($value, $availableRacks)){
                                    $fail("Invalid rack");
                                }
                            }
                        ];
                    })
                    ->required(),
                TextInput::make('number')->nullable(),
                Select::make('status')->options( array_combine(Rack::$statuses, Rack::$statuses) )->required(),
            ]);
    }
}
