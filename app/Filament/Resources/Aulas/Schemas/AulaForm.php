<?php

namespace App\Filament\Resources\Aulas\Schemas;

use Filament\Schemas\Schema;

class AulaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                \Filament\Forms\Components\TextInput::make('nombre')->required()->label('Nombre del Aula'),
                \Filament\Forms\Components\Select::make('tipo')
                    ->options([
                        'salon' => 'Salón',
                        'oficina' => 'Oficina',
                        'auditorio' => 'Auditorio',
                    ])->required()->label('Tipo de Aula'),
                \Filament\Forms\Components\TextInput::make('ubicacion')->label('Ubicación'),
            ]);
    }
}
