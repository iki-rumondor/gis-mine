<?php

namespace App\Filament\Resources\ForestAreas\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class ForestAreaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kawasan')
                    ->description('Data identitas dan tampilan layer kawasan di peta.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kawasan')
                            ->required()
                            ->columnSpanFull(),

                        Select::make('type')
                            ->label('Jenis Kawasan')
                            ->options([
                                'hutan_lindung' => 'Hutan Lindung',
                                'hutan_produksi' => 'Hutan Produksi',
                                'kawasan_konservasi' => 'Kawasan Konservasi',
                                'permukiman' => 'Permukiman',
                                'pertanian' => 'Pertanian',
                                'industri' => 'Industri',
                                'pertambangan' => 'Wilayah Izin Pertambangan',
                                'lainnya' => 'Lainnya',
                            ])
                            ->columnSpanFull()
                            ->required(),

                        TextInput::make('opacity')
                            ->label('Transparansi Layer (0.0 – 1.0)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(1)
                            ->step(0.05)
                            ->default(0.35),

                        ColorPicker::make('color')
                            ->label('Warna Layer')
                            ->default('#3388ff'),

                        Toggle::make('visible_on_public')
                            ->label('Tampilkan di Peta Publik')
                            ->columnSpanFull()
                            ->default(true),

                        Textarea::make('description')
                            ->label('Deskripsi Kawasan')
                            ->rows(2)
                            ->columnSpanFull(),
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
