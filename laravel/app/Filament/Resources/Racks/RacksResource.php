<?php

namespace App\Filament\Resources\Racks;

use App\Filament\Resources\Racks\Pages\CreateRack;
use App\Filament\Resources\Racks\Pages\EditRack;
use App\Filament\Resources\Racks\Pages\ListRacks;
use App\Filament\Resources\Racks\Pages\ViewRack;
use App\Filament\Resources\Racks\RelationManagers\LevelsRelationManager;
use App\Filament\Resources\Racks\Schemas\RackForm;
use App\Filament\Resources\Racks\Tables\RacksTable;
use App\Models\Rack;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RacksResource extends Resource
{
    protected static ?string $model = Rack::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::TableCells;

    protected static ?string $recordTitleAttribute = 'number';

    public static function getNavigationGroup(): ?string
    {
        return __('Warehouses');
    }

    public static function getNavigationSort(): ?int
    {
        return 4;
    }

    public static function form(Schema $schema): Schema
    {
        return RackForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RacksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            LevelsRelationManager::class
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
            'index' => ListRacks::route('/'),
            'create' => CreateRack::route('/create'),
            'view' => ViewRack::route('/{record}'),
            'edit' => EditRack::route('/{record}/edit'),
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
