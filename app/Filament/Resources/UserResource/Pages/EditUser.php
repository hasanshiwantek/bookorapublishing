<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['role_id'] = $this->record
            ->roles()
            ->first()
            ?->id;

        return $data;
    }

    protected function afterSave(): void
    {
        $roleId = $this->data['role_id'] ?? null;

        if ($roleId) {
            $role = \Spatie\Permission\Models\Role::find($roleId);

            if ($role) {
                $this->record->syncRoles([$role]);
            }
        }
    }
}