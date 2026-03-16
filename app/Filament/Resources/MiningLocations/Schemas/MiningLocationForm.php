<?php

namespace App\Filament\Resources\MiningLocations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class MiningLocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(1)->columnSpanFull()->schema([
                    Section::make('Informasi Dasar')
                        ->schema([
                            TextInput::make('name')
                                ->label('Nama Tambang')
                                ->required(),
                            Select::make('permit_id')
                                ->label('Nomor Izin')
                                ->relationship('permit', 'permit_number'),

                            Select::make('status')
                                ->label('Status Tambang')
                                ->options(['legal' => 'Legal', 'illegal' => 'Ilegal'])
                                ->required(),

                            Select::make('district_id')
                                ->label('Kecamatan')
                                ->relationship('district', 'name')
                                ->required(),

                            Textarea::make('description')
                                ->label('Deskripsi')
                                ->columnSpanFull(),
                        ])->columns(2),

                    Section::make('Lokasi Spasial')
                        ->description('Tentukan koordinat lokasi tambang di peta.')
                        ->schema([
                            View::make('filament.forms.components.location-picker'),

                            TextInput::make('latitude')
                                ->label('Latitude')
                                ->required()
                                ->numeric()
                                ->readOnly()
                                ->extraAttributes(['data-lat' => 'true']), // marker for JS

                            TextInput::make('longitude')
                                ->label('Longitude')
                                ->required()
                                ->numeric()
                                ->readOnly()
                                ->extraAttributes(['data-lng' => 'true']), // marker for JS
                        ]),
                ])
            ]);
    }
}
