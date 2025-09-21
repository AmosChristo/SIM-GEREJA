<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WartaJemaatResource\Pages;
use App\Filament\Resources\WartaJemaatResource\RelationManagers;
use App\Models\WartaJemaat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;

class WartaJemaatResource extends Resource
{
    protected static ?string $model = WartaJemaat::class;
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?int $navigationSort = 2; // urutan Warta Jemaat

    protected static ?string $navigationLabel = 'Warta Jemaat';
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('judul')->required()->maxLength(255),
            Forms\Components\Textarea::make('deskripsi')->required(),
            FileUpload::make('gambar')
                ->label('Gambar Warta')
                ->directory('warta-jemaat')
                ->image()
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('judul'),
            Tables\Columns\ImageColumn::make('gambar'),
            Tables\Columns\TextColumn::make('created_at')->dateTime(),
        ]);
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
            'index' => Pages\ListWartaJemaats::route('/'),
            'create' => Pages\CreateWartaJemaat::route('/create'),
            'edit' => Pages\EditWartaJemaat::route('/{record}/edit'),
        ];
    }
}
