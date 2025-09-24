<?php

namespace App\Filament\Resources\Objetos\Pages;

use App\Filament\Resources\Objetos\ObjetoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListObjetos extends ListRecords
{
    protected static string $resource = ObjetoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
