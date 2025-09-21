<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AbsensiPelayanResource\Pages;
use App\Models\AbsensiPelayan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;



class AbsensiPelayanResource extends Resource
{
    protected static ?string $model = AbsensiPelayan::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Pelayan';
    protected static ?string $navigationLabel = 'Absensi Pelayan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('anggota_keluarga_id')
                    ->relationship('anggota', 'nama_lengkap')
                    ->required(),
                Forms\Components\Select::make('role_pelayan_id')
                    ->relationship('role', 'nama_role')
                    ->required(),
                Forms\Components\Select::make('event_id')
                    ->relationship('event', 'nama_event')
                    ->searchable()
                    ->nullable(),
                Forms\Components\Select::make('tipe_kehadiran')
                    ->options([
                        'Jumat' => 'Jumat',
                        'Sabtu' => 'Sabtu',
                        'Event' => 'Event',
                    ])->required(),
                Forms\Components\DatePicker::make('tanggal')->required(),
                Forms\Components\TimePicker::make('jam')->required(),
                Forms\Components\Select::make('status')
                    ->options([
                        'Hadir' => 'Hadir',
                        'Izin' => 'Izin',
                        'Alpa' => 'Alpa',
                    ])->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
Tables\Columns\TextColumn::make('anggota.nama_lengkap')
    ->label('Nama Pelayan')
    ->searchable(query: function ($query, $search) {
        $query->whereHas('anggota', function ($q) use ($search) {
            $q->where('nama_lengkap', 'like', "%{$search}%");
        });
    }),
                Tables\Columns\TextColumn::make('role.nama_role')->label('Role'),
                Tables\Columns\TextColumn::make('event.nama_event')->label('Event')->default('-'),
                Tables\Columns\TextColumn::make('tipe_kehadiran'),
                Tables\Columns\TextColumn::make('tanggal')->date(),
                Tables\Columns\TextColumn::make('jam'),
                Tables\Columns\BadgeColumn::make('status')->colors([
                    'success' => 'Hadir',
                    'warning' => 'Izin',
                    'danger' => 'Alpa',
                ]),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageAbsensiPelayans::route('/'),
        ];
    }
}
