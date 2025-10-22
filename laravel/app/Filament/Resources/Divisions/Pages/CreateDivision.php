<?php

namespace App\Filament\Resources\Divisions\Pages;

use App\Filament\Resources\Divisions\DivisionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class CreateDivision extends CreateRecord
{
    protected static string $resource = DivisionResource::class;

    protected function afterCreate(): void
    {
        $userIds = $this->data['users'] ?? [];
        foreach ($userIds as $userId) {
            $this->record->usersRelation()->create([
                'user_id' => $userId,
            ]);
        }
    }
}
