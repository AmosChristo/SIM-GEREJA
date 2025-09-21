<?php

namespace App\Filament\Resources\AbsensiPelayanResource\Pages;

use App\Filament\Resources\AbsensiPelayanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAbsensiPelayans extends ListRecords
{
    protected static string $resource = AbsensiPelayanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
