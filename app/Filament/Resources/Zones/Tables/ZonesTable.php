<?php

namespace App\Filament\Resources\Zones\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ZonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->select([
                'id',
                'zone_type_id',
                'name',
                'visible_on_public',
                'created_at',
            ]))
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Kawasan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('zoneType.name')
                    ->label('Jenis')
                    ->badge(),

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
