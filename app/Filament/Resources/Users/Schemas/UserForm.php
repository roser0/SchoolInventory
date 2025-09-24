<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                \Filament\Forms\Components\TextInput::make('name')->required()->label('Nombre'),
                \Filament\Forms\Components\TextInput::make('email')->email()->required()->label('Email'),
                \Filament\Forms\Components\Select::make('aula_id')
                    ->relationship('aula', 'nombre')->label('Aula Asignada'),
                \Filament\Forms\Components\Select::make('roles')
                    ->multiple()
                    ->relationship('roles', 'name')->label('Roles'),
            ]);
    }
}
