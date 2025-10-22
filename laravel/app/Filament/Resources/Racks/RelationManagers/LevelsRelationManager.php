<?php

namespace App\Filament\Resources\Racks\RelationManagers;

use App\Filament\Resources\Levels\LevelsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class LevelsRelationManager extends RelationManager
{
    protected static string $relationship = 'levels';

    protected static ?string $relatedResource = LevelsResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make()->url(fn (RelationManager $livewire) =>
                    LevelsResource::getUrl('create', ['rack_id' => $livewire->getOwnerRecord()->id])
                ),
            ]);
    }
}
