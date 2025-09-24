<?php

namespace App\Filament\Resources\Objetos\Pages;

use App\Filament\Resources\Objetos\ObjetoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditObjeto extends EditRecord
{
    protected static string $resource = ObjetoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
