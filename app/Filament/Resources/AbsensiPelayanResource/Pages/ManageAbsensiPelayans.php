<?php
namespace App\Filament\Resources\AbsensiPelayanResource\Pages;

use App\Filament\Resources\AbsensiPelayanResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageAbsensiPelayans extends ManageRecords
{
    protected static string $resource = AbsensiPelayanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(), // Tombol Tambah Data
        ];
    }
}
