<?php

namespace App\Filament\Resources\MiningPermits\Pages;

use App\Filament\Resources\MiningPermits\MiningPermitResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMiningPermit extends EditRecord
{
    protected static string $resource = MiningPermitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
