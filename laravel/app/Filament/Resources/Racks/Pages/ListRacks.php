<?php

namespace App\Filament\Resources\Racks\Pages;

use App\Filament\Resources\Racks\RacksResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRacks extends ListRecords
{
    protected static string $resource = RacksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
