<?php

namespace App\Filament\Resources\Objetos;

use App\Filament\Resources\Objetos\Pages\CreateObjeto;
use App\Filament\Resources\Objetos\Pages\EditObjeto;
use App\Filament\Resources\Objetos\Pages\ListObjetos;
use App\Filament\Resources\Objetos\Schemas\ObjetoForm;
use App\Filament\Resources\Objetos\Tables\ObjetosTable;
use App\Models\Objeto;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ObjetoResource extends Resource
{
    protected static ?string $model = Objeto::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ObjetoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ObjetosTable::configure($table);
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
            'index' => ListObjetos::route('/'),
            'create' => CreateObjeto::route('/create'),
            'edit' => EditObjeto::route('/{record}/edit'),
        ];
    }
}
