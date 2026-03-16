<?php

namespace App\Filament\Widgets;

use App\Models\MiningPermit;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Carbon;

class ExpiringPermitsWidget extends BaseWidget
{
    protected static ?string $heading = 'Izin Akan Berakhir (3 Bulan Terakhir)';

    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                MiningPermit::query()
                    ->where('valid_until', '<=', Carbon::now()->addMonths(3))
                    ->orderBy('valid_until', 'asc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('permit_number')
                    ->label('Nomor Izin')
                    ->searchable(),
                Tables\Columns\TextColumn::make('holder_name')
                    ->label('Pemegang Izin'),
                Tables\Columns\TextColumn::make('valid_until')
                    ->label('Masa Berlaku')
                    ->date()
                    ->color(fn ($state) => Carbon::parse($state)->isPast() ? 'danger' : 'warning'),
                Tables\Columns\TextColumn::make('days_until_expired')
                    ->label('Sisa Hari')
                    ->state(function (MiningPermit $record): string {
                        $diff = Carbon::now()->diffInDays($record->valid_until, false);
                        return $diff < 0 ? 'Sudah Berakhir' : "$diff Hari";
                    })
                    ->badge()
                    ->color(fn ($state) => $state === 'Sudah Berakhir' ? 'danger' : 'warning'),
            ])
            ->actions([
                Action::make('Lihat')
                    ->url(fn (MiningPermit $record): string => "/admin/mining-permits/{$record->id}/edit")
                    ->icon('heroicon-m-eye'),
            ]);
    }
}
