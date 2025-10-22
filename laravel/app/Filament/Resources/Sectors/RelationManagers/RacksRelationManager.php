<?php

namespace App\Filament\Resources\Sectors\RelationManagers;

use App\Filament\Resources\Racks\RacksResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class RacksRelationManager extends RelationManager
{
    protected static string $relationship = 'racks';

    protected static ?string $relatedResource = RacksResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make()->url(fn (RelationManager $livewire) =>
                    RacksResource::getUrl('create', ['sector_id' => $livewire->getOwnerRecord()->id])
                ),
            ]);
    }
}
