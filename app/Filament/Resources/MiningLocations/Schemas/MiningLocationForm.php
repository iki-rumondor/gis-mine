<?php

namespace App\Filament\Resources\MiningLocations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MiningLocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Tambang')
                    ->required(),
                TextInput::make('latitude')
                    ->label('Latitude')
                    ->required()
                    ->numeric(),
                TextInput::make('longitude')
                    ->label('Longitude')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->label('Status Tambang')
                    ->options(['legal' => 'Legal', 'illegal' => 'Ilegal'])
                    ->required(),
                Select::make('district_id')
                    ->label('Kecamatan')
                    ->relationship('district', 'name')
                    ->required(),
                Select::make('permit_id')
                    ->label('Nomor Izin')
                    ->relationship('permit', 'permit_number'),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
            ]);
    }
}
