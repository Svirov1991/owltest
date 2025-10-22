<?php

namespace App\Filament\Resources\Cells\Schemas;

use App\Models\Cell;
use App\Models\Level;
use App\Models\Rack;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CellForm
{
    public static function configure(Schema $schema): Schema
    {
        $levels = Level::all();
        return $schema
            ->components([
                Select::make('level_id')->options(
                    $levels->load('rack.sector.zone.warehouse')->mapWithKeys(function ($level) {
                        return [
                            $level->id => "Level - {$level->number} ( Rack-{$level->rack->number} -> {$level->rack->sector->name} -> {$level->rack->sector->zone->name} -> {$level->rack->sector->zone->warehouse->name} )",
                        ];
                        })->toArray()
                    )
                    ->default(fn () => request()->integer('level_id'))
                    ->required()->rules(function () use ($levels)  {
                    return [
                        'required',
                        function ($attribute, $value, $fail) use ($levels) {
                            $availableLevels = $levels->pluck('id')->toArray();
                            if(!in_array($value, $availableLevels)){
                                $fail("Invalid level");
                            }
                        }
                    ];
                }),
                TextInput::make('number')->required(),
                TextInput::make('full_address')->nullable(),
                TextInput::make('barcode')->nullable(),
                TextInput::make('width')->numeric()->nullable(),
                TextInput::make('height')->numeric()->nullable(),
                TextInput::make('depth')->numeric()->nullable(),
                TextInput::make('max_weight')->numeric()->nullable(),
                Select::make('status')->options( array_combine(Cell::$statuses, Cell::$statuses))->required(),
                TextInput::make('current_weight')->numeric()->nullable(),
                TextInput::make('parcels_count')->integer()->nullable(),
            ]);
    }
}
