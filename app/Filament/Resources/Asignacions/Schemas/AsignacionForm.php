<?php

namespace App\Filament\Resources\Asignacions\Schemas;

use Filament\Schemas\Schema;

class AsignacionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                \Filament\Forms\Components\Select::make('user_id')
                    ->relationship('user', 'email')->required()->label('Profesor'),
                \Filament\Forms\Components\Select::make('aula_id')
                    ->relationship('aula', 'nombre')->required()->label('Aula'),
            ]);
    }
}
