<?php

namespace App\Filament\Resources\ZoneTypes\Pages;

use App\Filament\Resources\ZoneTypes\ZoneTypeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewZoneType extends ViewRecord
{
    protected static string $resource = ZoneTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
