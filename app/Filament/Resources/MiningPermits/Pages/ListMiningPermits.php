<?php

namespace App\Filament\Resources\MiningPermits\Pages;

use App\Filament\Resources\MiningPermits\MiningPermitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMiningPermits extends ListRecords
{
    protected static string $resource = MiningPermitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
