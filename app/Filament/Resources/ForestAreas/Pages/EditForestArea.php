<?php

namespace App\Filament\Resources\ForestAreas\Pages;

use App\Filament\Resources\ForestAreas\ForestAreaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditForestArea extends EditRecord
{
    protected static string $resource = ForestAreaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
