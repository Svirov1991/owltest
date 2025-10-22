<?php

namespace App\Filament\Resources\Zones\Tables;

use App\Filament\Resources\Zones\ZonesResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\RichEditor\TextColor;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ZonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('warehouse.name')->label('Warehouse')->searchable()->sortable()->sortable(),
                TextColumn::make('code')->searchable(),
                TextColumn::make('status')->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
//            ->recordUrl(
//                function ($record) {
//                    if (auth()->user()->can('update', $record)) {
//                        return route('filament.admin.resources.zones.edit', ['record' => $record]);
//                    }
//                    return route('filament.admin.resources.zones.view', ['record' => $record]);
//                }
//            )
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
