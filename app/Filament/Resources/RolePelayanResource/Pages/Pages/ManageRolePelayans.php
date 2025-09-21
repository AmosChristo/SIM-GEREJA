<?php

namespace App\Filament\Resources\RolePelayanResource\Pages;

use App\Filament\Resources\RolePelayanResource;
use Filament\Resources\Pages\ManageRecords;

class ManageRolePelayans extends ManageRecords
{
    protected static string $resource = RolePelayanResource::class;

    protected static ?string $title = 'Kelola Role Pelayan';
}
