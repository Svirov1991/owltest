<?php

namespace App\Filament\Resources\Racks\Pages;

use App\Filament\Resources\Racks\RacksResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRack extends ViewRecord
{
    protected static string $resource = RacksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
