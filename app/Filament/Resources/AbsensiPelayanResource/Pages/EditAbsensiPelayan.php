<?php

namespace App\Filament\Resources\AbsensiPelayanResource\Pages;

use App\Filament\Resources\AbsensiPelayanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAbsensiPelayan extends EditRecord
{
    protected static string $resource = AbsensiPelayanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
