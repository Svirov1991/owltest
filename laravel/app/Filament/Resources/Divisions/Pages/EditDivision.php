<?php

namespace App\Filament\Resources\Divisions\Pages;

use App\Filament\Resources\Divisions\DivisionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditDivision extends EditRecord
{
    protected static string $resource = DivisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['users'] = $this->record->usersRelation()->pluck('user_id')->toArray();

        return $data;
    }

    protected function afterSave(): void
    {
        $userIds = collect($this->data['users'] ?? []);
        $existingIds = $this->record->usersRelation()->pluck('user_id');

        $this->record->usersRelation()
            ->whereNotIn('user_id', $userIds)
            ->delete();

        $newIds = $userIds->diff($existingIds);
        foreach ($newIds as $userId) {
            $this->record->usersRelation()->create(['user_id' => $userId]);
        }
    }

}
