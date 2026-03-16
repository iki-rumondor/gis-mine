<?php

namespace App\Filament\Resources\Zones\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class ZonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Kawasan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('zoneType.name')
                    ->label('Jenis')
                    ->badge()
                    ->sortable(),

                Tables\Columns\ColorColumn::make('color')
                    ->label('Warna'),

                Tables\Columns\IconColumn::make('visible_on_public')
                    ->label('Publik')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('zone_type_id')
                    ->label('Jenis Kawasan')
                    ->relationship('zoneType', 'name'),
            ]);
    }
}
