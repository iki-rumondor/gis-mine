<?php

namespace App\Filament\Resources\MiningLocations\Pages;

use App\Filament\Resources\MiningLocations\MiningLocationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMiningLocations extends ListRecords
{
    protected static string $resource = MiningLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
