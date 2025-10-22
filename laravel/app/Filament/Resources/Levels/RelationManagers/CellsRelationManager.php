<?php

namespace App\Filament\Resources\Levels\RelationManagers;

use App\Filament\Resources\Cells\CellsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class CellsRelationManager extends RelationManager
{
    protected static string $relationship = 'cells';

    protected static ?string $relatedResource = CellsResource::class;


    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make()->url(fn (RelationManager $livewire) =>
                    CellsResource::getUrl('create', ['level_id' => $livewire->getOwnerRecord()->id])
                ),
            ]);
    }
}
