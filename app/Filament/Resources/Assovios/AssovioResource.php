<?php

namespace App\Filament\Resources\Assovios;

use App\Filament\Resources\Assovios\Pages\CreateAssovio;
use App\Filament\Resources\Assovios\Pages\EditAssovio;
use App\Filament\Resources\Assovios\Pages\ListAssovios;
use App\Filament\Resources\Assovios\Schemas\AssovioForm;
use App\Filament\Resources\Assovios\Tables\AssoviosTable;
use App\Models\Assovio;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AssovioResource extends Resource
{
    protected static ?string $model = Assovio::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return AssovioForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssoviosTable::configure($table);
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
            'index' => ListAssovios::route('/'),
            'create' => CreateAssovio::route('/create'),
            'edit' => EditAssovio::route('/{record}/edit'),
        ];
    }
}
