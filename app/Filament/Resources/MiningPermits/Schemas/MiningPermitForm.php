<?php

namespace App\Filament\Resources\MiningPermits\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MiningPermitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('permit_number')
                    ->label('Nomor Izin')
                    ->required(),
                TextInput::make('holder_name')
                    ->label('Nama Pemegang Izin')
                    ->required(),
                DatePicker::make('valid_from')
                    ->label('Berlaku Mulai')
                    ->required(),
                DatePicker::make('valid_until')
                    ->label('Berlaku Sampai')
                    ->required(),
            ]);
    }
}
