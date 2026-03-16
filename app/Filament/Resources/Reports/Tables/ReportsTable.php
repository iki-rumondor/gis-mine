<?php

namespace App\Filament\Resources\Reports\Tables;

use App\Enums\ReportStatusEnum;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reporter_name')
                    ->label('Nama Pelapor')
                    ->searchable(),
                TextColumn::make('contact')
                    ->label('Kontak')
                    ->searchable(),
                TextColumn::make('reporter_ip')
                    ->label('IP Pelapor')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (ReportStatusEnum $state): string => $state->label())
                    ->color(fn (ReportStatusEnum $state): string => $state->color()),
                TextColumn::make('created_at')
                    ->label('Waktu Lapor')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat Laporan'),
            ])
            ->toolbarActions([
                //
            ]);
    }
}
