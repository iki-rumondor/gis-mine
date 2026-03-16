<?php

namespace App\Filament\Resources\ZoneTypes\Pages;

use App\Filament\Resources\ZoneTypes\ZoneTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditZoneType extends EditRecord
{
    protected static string $resource = ZoneTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
