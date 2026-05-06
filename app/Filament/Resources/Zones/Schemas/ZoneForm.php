<?php

namespace App\Filament\Resources\Zones\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class ZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informasi Kawasan')
                    ->description('Data identitas kawasan di peta.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kawasan')
                            ->required()
                            ->columnSpanFull(),

                        Select::make('zone_type_id')
                            ->label('Jenis Kawasan')
                            ->relationship('zoneType', 'name')
                            ->searchable()
                            ->preload()
                            ->columnSpanFull()
                            ->required(),

                        Toggle::make('visible_on_public')
                            ->label('Tampilkan di Peta Publik')
                            ->columnSpanFull()
                            ->default(true),
                    ]),

                Section::make('Data Spasial (Peta)')
                    ->description('Gunakan fitur gambar di bawah ini untuk menentukan area kawasan di peta.')
                    ->schema([
                        View::make('filament.forms.components.zone-map-drawer'),

                        Hidden::make('geojson')
                            ->required()
                            ->helperText('Area GeoJSON akan dihasilkan otomatis setelah Anda menggambar di peta.'),
                    ]),
            ]);
    }
}
