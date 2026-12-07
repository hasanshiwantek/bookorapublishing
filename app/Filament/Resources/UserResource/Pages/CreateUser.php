<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function afterCreate(): void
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