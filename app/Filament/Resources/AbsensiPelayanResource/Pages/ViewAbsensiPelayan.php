<?php

namespace App\Filament\Resources\AbsensiPelayanResource\Pages;

use App\Filament\Resources\AbsensiPelayanResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAbsensiPelayan extends ViewRecord
{
    protected static string $resource = AbsensiPelayanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
