<?php

namespace App\Filament\Resources\RolePelayanResource\Pages;

use App\Filament\Resources\RolePelayanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRolePelayans extends ListRecords
{
    protected static string $resource = RolePelayanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
