<?php

namespace App\Filament\Resources\ZoneTypes\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ZoneTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Jenis')
                    ->required()
                    ->maxLength(255),
                ColorPicker::make('color')
                    ->label('Warna Layer')
                    ->required()
                    ->default('#3b82f6'),
                TextInput::make('opacity')
                    ->label('Transparansi (0 - 1)')
                    ->required()
                    ->numeric()
                    ->default(0.5)
                    ->minValue(0)
                    ->maxValue(1)
                    ->step(0.1),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
            ]);
    }
}
