<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JemaatResource\Pages;
use App\Filament\Resources\JemaatResource\RelationManagers;
use App\Models\Jemaat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class JemaatResource extends Resource
{
    protected static ?string $model = Jemaat::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?int $navigationSort = 3; // urutan Jemaat


    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                TextInput::make('alamat')->required()->label('Alamat'),

                Repeater::make('anggotaKeluarga')
                    ->relationship()
                    ->schema([
                        TextInput::make('nama_lengkap')->required()
                        ->helperText('nama tidak disertakan dengan gelar, contoh: Budi Santoso'),
                        Select::make('jenis_kelamin')
                            ->options(['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan'])
                            ->required(),
                        TextInput::make('tempat_lahir')->required(),
                        Forms\Components\DatePicker::make('tanggal_lahir')->required(),
                        Select::make('golongan_darah')
                            ->options([
                                'A' => 'A',
                                'B' => 'B',
                                'AB' => 'AB',
                                'O' => 'O'
                            ])
                            ->nullable(),
                        Select::make('status_menikah')
                            ->options(['Menikah' => 'Menikah', 'Belum Menikah' => 'Belum Menikah'])->required(),
                        Select::make('status_baptis')
                            ->options(['Sudah' => 'Sudah', 'Belum' => 'Belum'])->required(),
                        TextInput::make('nomor_hp')
                            ->required()
                            ->rule('regex:/^\+62[0-9]{9,13}$/') // +62 diikuti 9-13 digit angka
                            ->placeholder('+6281234567890')
                            ->helperText('Nomor harus diawali +62 dan memiliki 9-13 digit angka setelahnya.'),
                    ])
                    ->createItemButtonLabel('Tambah Anggota')
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->label('ID')->searchable(),
            Tables\Columns\TextColumn::make('alamat')->searchable(),
            Tables\Columns\TextColumn::make('anggotaKeluarga.nama_lengkap')
                    ->label('Anggota')
                    ->searchable(query: function ($query, $search) {
                        $query->orWhereHas('anggotaKeluarga', function ($q) use ($search) {
                            $q->where('nama_lengkap', 'like', "%{$search}%");
                        });
                    }),
            ])
            ->filters([
                //
            ])
            ->defaultSort('id', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJemaats::route('/'),
            'create' => Pages\CreateJemaat::route('/create'),
            'view' => Pages\ViewJemaat::route('/{record}'),
            'edit' => Pages\EditJemaat::route('/{record}/edit'),
        ];
    }
}
