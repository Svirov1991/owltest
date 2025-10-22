<?php

namespace App\Filament\Resources\Cells;

use App\Filament\Resources\Cells\Pages\CreateCell;
use App\Filament\Resources\Cells\Pages\EditCell;
use App\Filament\Resources\Cells\Pages\ListCells;
use App\Filament\Resources\Cells\Pages\ViewCell;
use App\Filament\Resources\Cells\RelationManagers\CellContentsRelationManager;
use App\Filament\Resources\Cells\Schemas\CellForm;
use App\Filament\Resources\Cells\Tables\CellsTable;
use App\Models\Cell;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CellsResource extends Resource
{
    protected static ?string $model = Cell::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::SquaresPlus;

    protected static ?string $recordTitleAttribute = 'number';

    public static function getNavigationGroup(): ?string
    {
        return __('Warehouses');
    }

    public static function getNavigationSort(): ?int
    {
        return 6;
    }

    public static function form(Schema $schema): Schema
    {
        return CellForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CellsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            CellContentsRelationManager::class
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCells::route('/'),
            'create' => CreateCell::route('/create'),
            'view' => ViewCell::route('/{record}'),
            'edit' => EditCell::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

}
