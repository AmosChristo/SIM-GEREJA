<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HomeResource\Pages;
use App\Filament\Resources\HomeResource\RelationManagers;
use App\Models\Home;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;


class HomeResource extends Resource
{
    protected static ?string $model = Home::class;
    protected static ?string $navigationIcon = 'heroicon-o-home-modern';
    protected static ?int $navigationSort = 1; // urutan Home

    protected static ?string $navigationLabel = 'Home';
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Textarea::make('kata_sambutan')->label('Kata Sambutan')->required(),
            Forms\Components\Textarea::make('visi')->label('Visi')->required(),
            Forms\Components\Textarea::make('misi')->label('Misi')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('kata_sambutan')->limit(50),
            Tables\Columns\TextColumn::make('visi')->limit(50),
            Tables\Columns\TextColumn::make('misi')->limit(50),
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
            'index' => Pages\ListHomes::route('/'),
            'create' => Pages\CreateHome::route('/create'),
            'edit' => Pages\EditHome::route('/{record}/edit'),
        ];
    }
}
