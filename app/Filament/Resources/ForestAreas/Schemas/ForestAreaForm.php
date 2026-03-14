<?php

namespace App\Filament\Resources\ForestAreas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ForestAreaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Kawasan')
                    ->required(),
                TextInput::make('type')
                    ->label('Jenis Kawasan')
                    ->required(),
                \Filament\Forms\Components\Textarea::make('geojson')
                    ->label('Data GeoJSON (Polygon)'),
            ]);
    }
}
