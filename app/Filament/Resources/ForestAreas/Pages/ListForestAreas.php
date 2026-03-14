<?php

namespace App\Filament\Resources\ForestAreas\Pages;

use App\Filament\Resources\ForestAreas\ForestAreaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListForestAreas extends ListRecords
{
    protected static string $resource = ForestAreaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
