<?php

namespace App\Filament\Resources\ZoneTypes\Pages;

use App\Filament\Resources\ZoneTypes\ZoneTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListZoneTypes extends ListRecords
{
    protected static string $resource = ZoneTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
