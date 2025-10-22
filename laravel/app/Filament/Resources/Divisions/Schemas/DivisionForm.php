<?php

namespace App\Filament\Resources\Divisions\Schemas;

use App\Models\Division;
use App\Models\User;
use App\Models\Warehouse;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class DivisionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(255),
                Textarea::make('description')->nullable(),
                Select::make('type')->options(array_combine(\App\Models\Division::$statuses, \App\Models\Division::$statuses))->required(),
                TextInput::make('code')->nullable()->maxLength(255),
                Select::make('parent_division_id')
                    ->options(function (callable $get, ?Model $record) {
                        if ($record) {
                            $result = Division::where('id', '!=', $record->id)
                                ->pluck('name', 'id')->toArray();
                        }else{
                            $result = Division::pluck('name', 'id')->toArray();
                        }

                        $result = [ -1 => 'None'] + $result;

                        return $result;
                    })
                    ->default(-1)->nullable(false),
                TextInput::make('sort_order')->numeric()->nullable(),
                Select::make('manager_id')
                    ->label('Manager')
                    ->options( User::all()->pluck('email', 'id') ),
                Select::make('users')
                    ->options( User::all()->pluck('email', 'id') )
                    ->multiple()
                    ->columnSpanFull(),
                Select::make('warehouses')
                    ->relationship('warehouses', 'name')
                    ->options( Warehouse::all()->pluck('name', 'id') )
                    ->multiple()
                    ->columnSpanFull(),
            ]);
    }
}
