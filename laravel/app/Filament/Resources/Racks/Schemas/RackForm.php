<?php

namespace App\Filament\Resources\Racks\Schemas;

use App\Models\Rack;
use App\Models\Sector;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RackForm
{
    public static function configure(Schema $schema): Schema
    {
        $sectors = Sector::all();

        return $schema
            ->components([
                Select::make('sector_id')
                    ->options(
                        $sectors->load('zone.warehouse')->mapWithKeys(function ($sector) {
                            return [
                                $sector->id => "{$sector->name} ( {$sector->zone->name} -> {$sector->zone->warehouse->name} )",
                            ];
                        })->toArray()

                    )
                    ->rules(function () use ($sectors)  {
                        return [
                            'required',
                            function ($attribute, $value, $fail) use ($sectors) {
                                $availableSectors = $sectors->pluck('id')->toArray();
                                if(!in_array($value, $availableSectors)){
                                    $fail("Invalid sector");
                                }
                            }
                        ];
                    })
                    ->required()
                    ->default(fn () => request()->integer('sector_id')),
                Select::make('status')->options(array_combine(Rack::$statuses, Rack::$statuses))->required(),
                TextInput::make('number')->required(),
                TextInput::make('levels_count')->integer()->nullable(),
                TextInput::make('cells_per_level')->integer()->nullable(),
            ]);
    }
}
