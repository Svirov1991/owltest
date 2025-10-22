<?php

namespace App\Filament\Resources\Zones\RelationManagers;

use App\Filament\Resources\Sectors\SectorsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class SectorsRelationManager extends RelationManager
{
    protected static string $relationship = 'sectors';

    protected static ?string $relatedResource = SectorsResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make()->url(fn (RelationManager $livewire) =>
                SectorsResource::getUrl('create', ['zone_id' => $livewire->getOwnerRecord()->id])
                ),
            ]);
    }
}
