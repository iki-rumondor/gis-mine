<?php

namespace App\Filament\Resources\MiningLocations\Pages;

use App\Filament\Resources\MiningLocations\MiningLocationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMiningLocation extends EditRecord
{
    protected static string $resource = MiningLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
