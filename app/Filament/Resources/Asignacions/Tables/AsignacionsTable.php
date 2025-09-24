<?php

namespace App\Filament\Resources\Asignacions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class AsignacionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('user.email')->label('Profesor'),
                \Filament\Tables\Columns\TextColumn::make('aula.nombre')->label('Aula'),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('aula_id')
                    ->relationship('aula', 'nombre')->label('Aula'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
