<?php

namespace App\Filament\Resources\Objetos\Schemas;

use Filament\Schemas\Schema;

class ObjetoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                \Filament\Forms\Components\TextInput::make('nombre')->required()->label('Nombre del Objeto'),
                \Filament\Forms\Components\Select::make('estado')
                    ->options([
                        'bueno' => 'Bueno',
                        'regular' => 'Regular',
                        'malo' => 'Malo',
                    ])->required()->label('Estado'),
                \Filament\Forms\Components\TextInput::make('cantidad')->numeric()->minValue(1)->required()->label('Cantidad'),
                \Filament\Forms\Components\Select::make('aula_id')
                    ->relationship('aula', 'nombre')->required()->label('Aula'),
            ]);
    }
}
