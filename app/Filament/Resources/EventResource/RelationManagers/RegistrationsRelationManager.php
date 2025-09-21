<?php

namespace App\Filament\Resources\EventResource\RelationManagers;

use App\Models\AnggotaKeluarga;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Support\Str;

class RegistrationsRelationManager extends RelationManager
{
    protected static string $relationship = 'registrations';
    protected static ?string $title = 'Pendaftar Event';

    public function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('anggota_keluarga_id')
                    ->label('Anggota Jemaat')
                    ->options(function () {
                        return AnggotaKeluarga::with('jemaat')
                            ->get()
                            ->mapWithKeys(function ($anggota) {
                                $jemaat = $anggota->jemaat?->alamat ?? 'Alamat tidak diketahui';
                                return [$anggota->id => "{$anggota->nama_lengkap} - {$jemaat}"];
                            })
                            ->toArray();
                    })
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('kode_pendaftaran')
                    ->default(fn () => strtoupper(Str::random(8)))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->disabled(fn ($context) => $context === 'edit'),
            ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_pendaftaran')
                    ->label('Kode Pendaftaran')
                    ->searchable(), // bisa dicari

                Tables\Columns\TextColumn::make('anggotaKeluarga.nama_lengkap')
                    ->label('Nama Anggota Jemaat')
                    ->searchable(), // bisa dicari

                Tables\Columns\TextColumn::make('anggotaKeluarga.jemaat.alamat')
                    ->label('Alamat Jemaat'),

                Tables\Columns\TextColumn::make('status_kehadiran')
                    ->label('Status Kehadiran')
                    ->badge()
                    ->colors([
                        'danger' => 'belum',
                        'success' => 'hadir',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Tanggal Daftar'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),

                Action::make('checkin')
                    ->label('Check-in')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status_kehadiran === 'belum')
                    ->action(function ($record) {
                        $record->update(['status_kehadiran' => 'hadir']);
                    }),
            ])
            ->emptyStateHeading('Belum ada pendaftar')
            ->emptyStateDescription('Klik tombol + Create untuk menambahkan pendaftar baru.');
    }
}
