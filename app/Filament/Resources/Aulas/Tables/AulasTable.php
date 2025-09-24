<?php

namespace App\Filament\Resources\Aulas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class AulasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('nombre')->label('Nombre'),
                \Filament\Tables\Columns\TextColumn::make('tipo')->label('Tipo'),
                \Filament\Tables\Columns\TextColumn::make('ubicacion')->label('Ubicación'),
                \Filament\Tables\Columns\TextColumn::make('objetos_count')
                    ->counts('objetos')->label('Cantidad de Objetos'),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('tipo')
                    ->options([
                        'salon' => 'Salón',
                        'oficina' => 'Oficina',
                        'auditorio' => 'Auditorio',
                    ])->label('Tipo de Aula'),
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
