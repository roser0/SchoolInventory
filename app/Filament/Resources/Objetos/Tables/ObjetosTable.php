<?php

namespace App\Filament\Resources\Objetos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class ObjetosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('nombre')->label('Nombre'),
                \Filament\Tables\Columns\TextColumn::make('estado')->label('Estado'),
                \Filament\Tables\Columns\TextColumn::make('cantidad')->label('Cantidad'),
                \Filament\Tables\Columns\TextColumn::make('aula.nombre')->label('Aula'),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('estado')
                    ->options([
                        'bueno' => 'Bueno',
                        'regular' => 'Regular',
                        'malo' => 'Malo',
                    ])->label('Estado'),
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
