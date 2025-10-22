<?php

namespace App\Filament\Resources\Warehouses\RelationManagers;

use App\Filament\Resources\Zones\ZonesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class ZonesRelationManager extends RelationManager
{
    protected static string $relationship = 'zones';

    protected static ?string $relatedResource = ZonesResource::class;


    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make()
                    ->url(fn (RelationManager $livewire) =>
                        ZonesResource::getUrl('create', ['warehouse_id' => $livewire->getOwnerRecord()->id])
                    )
            ]);
    }
}
