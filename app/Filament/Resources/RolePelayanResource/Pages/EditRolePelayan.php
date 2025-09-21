<?php

namespace App\Filament\Resources\RolePelayanResource\Pages;

use App\Filament\Resources\RolePelayanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRolePelayan extends EditRecord
{
    protected static string $resource = RolePelayanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
