<?php

namespace App\Filament\Resources\Companies\Tables;

use App\Models\Company;
use App\Models\Tenant;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Auth;

class CompaniesTable
{
    public static function configure(Table $table): Table
    {
        $rootFilters = isRoot() ? [ TrashedFilter::make() ] : [];

        $ownerActions = [];
        if(isRoot()){
            $ownerActions[] = Action::make('Leave')
                ->button()
                ->hidden(function (Company $record) {
                    return $record->id !== auth()->user()->company_id;
                })
                ->color('danger')
                ->outlined()
                ->action(function (Company $record, \Illuminate\Http\Request $request) {
                    $user = auth()->user();

                    if (isRoot()) {
                        $user->update(['company_id' => null]);
                        Auth::logout();
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                    }

                    return redirect()->route('filament.admin.resources.companies.index');
                });
        }
        if (isOwner() || isRoot()) {
            $ownerActions[] = Action::make('Switch')
                ->button()
                ->hidden(function (Company $record) {
                    return $record->id === auth()->user()->company_id;
                })
                ->color('primary')
                ->outlined()
                ->action(function (Company $record, \Illuminate\Http\Request $request) {
                    $user = auth()->user();

                    if ($record->owner_id === $user->id || isRoot()) {
                        $user->update(['company_id' => $record->id]);
                        Auth::logout();
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                    }

                    return redirect()->route('filament.admin.resources.companies.index');
                });
        }

        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('tenant_id')
                    ->numeric()
                    ->hidden(!isRoot())
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                ...$rootFilters,
            ])
            ->recordActions([
                ...$ownerActions,
                ViewAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

}
