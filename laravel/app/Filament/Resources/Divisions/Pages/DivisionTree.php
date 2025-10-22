<?php

namespace App\Filament\Resources\Divisions\Pages;

use App\Filament\Resources\Divisions\DivisionResource;
use Filament\Actions\Action;
use SolutionForest\FilamentTree\Resources\Pages\TreePage;
use Illuminate\Database\Eloquent\Builder;

class DivisionTree extends TreePage
{
    protected static string $resource = DivisionResource::class;

    protected static int $maxDepth = 5;

    protected function getTreeToolbarActions(): array
    {
        return [];
    }

    protected function getActions(): array
    {
        return [
            $this->getCreateAction(),
            // SAMPLE CODE, CAN DELETE
            //\Filament\Pages\Actions\Action::make('sampleAction'),
            Action::make('go_to_list')
                ->label('List')
                ->icon('heroicon-o-numbered-list')
                ->color('info')
                ->url(route('filament.admin.resources.divisions.index')),
        ];
    }

    protected function hasDeleteAction(): bool
    {
        return false;
    }

    protected function hasEditAction(): bool
    {
        return true;
    }

    protected function hasViewAction(): bool
    {
        return false;
    }

    protected function getHeaderWidgets(): array
    {
        return [];
    }

    protected function getFooterWidgets(): array
    {
        return [];
    }

    // CUSTOMIZE ICON OF EACH RECORD, CAN DELETE
    // public function getTreeRecordIcon(?\Illuminate\Database\Eloquent\Model $record = null): ?string
    // {
    //     return null;
    // }

    public function getTreeRecordTitle(?\Illuminate\Database\Eloquent\Model $record = null): string
    {
        if (!$record) return '';

        return "[{$record->id}] {$record->name}";
    }

    public function getTreeRecordIcon(?\Illuminate\Database\Eloquent\Model $record = null): ?string
    {
        if ($record->parent_division_id != -1) {
            return null; // No icon for child records
        }

        return match ($record->name) {
            'Categories' => 'heroicon-o-tag',
            'Products' => 'heroicon-o-shopping-bag',
            'Settings' => 'heroicon-o-cog',
            default => 'heroicon-o-folder',
        };

    }
}
