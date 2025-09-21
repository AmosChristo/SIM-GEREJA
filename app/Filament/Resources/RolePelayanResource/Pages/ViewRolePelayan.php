<?php

namespace App\Filament\Resources\RolePelayanResource\Pages;

use App\Filament\Resources\RolePelayanResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewRolePelayan extends ViewRecord
{
    protected static string $resource = RolePelayanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
