<?php

namespace App\Filament\Resources\ForestAreas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ForestAreasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Kawasan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Jenis Kawasan')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'hutan_lindung' => 'Hutan Lindung',
                        'hutan_produksi' => 'Hutan Produksi',
                        'kawasan_konservasi' => 'Kawasan Konservasi',
                        'permukiman' => 'Permukiman',
                        'pertanian' => 'Pertanian',
                        'industri' => 'Industri',
                        'pertambangan' => 'Wilayah Pertambangan',
                        default => ucfirst($state),
                    })
                    ->colors([
                        'success' => fn ($state) => in_array($state, ['hutan_lindung', 'kawasan_konservasi']),
                        'info' => fn ($state) => in_array($state, ['hutan_produksi', 'pertanian']),
                        'warning' => fn ($state) => in_array($state, ['pertambangan']),
                        'gray' => fn ($state) => in_array($state, ['permukiman', 'industri', 'lainnya']),
                    ])
                    ->searchable(),

                TextColumn::make('color')
                    ->label('Warna')
                    ->state(fn ($record) => $record->color)
                    ->html()
                    ->formatStateUsing(fn (string $state) => '<span style="display:inline-flex;align-items:center;gap:6px;"><span style="width:14px;height:14px;border-radius:3px;background:'.$state.';display:inline-block;border:1px solid #e2e8f0;"></span>'.$state.'</span>'),

                IconColumn::make('visible_on_public')
                    ->label('Tampil Publik')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray'),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('visible_on_public')
                    ->label('Status Publik')
                    ->trueLabel('Tampil di Publik')
                    ->falseLabel('Disembunyikan'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
