<?php

namespace App\Filament\Resources\Reports\Tables;

use App\Enums\ReportStatusEnum;
use App\Models\District;
use App\Models\MiningLocation;
use App\Models\Report;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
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
                Action::make('pinAsLocation')
                    ->label('Jadikan Lokasi Tambang')
                    ->color('success')
                    ->icon('heroicon-o-map-pin')
                    ->visible(fn (Report $record): bool => $record->status === ReportStatusEnum::VERIFIED)
                    ->modalHeading('Konfirmasi Lokasi Tambang')
                    ->modalDescription('Laporan ini akan diverifikasi dan didaftarkan sebagai lokasi tambang baru.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lokasi')
                            ->default(fn (Report $record): string => "Laporan: {$record->reporter_name}")
                            ->required(),
                        Select::make('district_id')
                            ->label('Kecamatan')
                            ->options(District::all()->pluck('name', 'id')->toArray())
                            ->searchable()
                            ->required(),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->default(fn (Report $record): string => $record->description),
                    ])
                    ->action(function (Report $record, array $data): void {
                        // Anti-duplication check (exact coordinates)
                        $exists = MiningLocation::where('latitude', $record->latitude)
                            ->where('longitude', $record->longitude)
                            ->exists();

                        if ($exists) {
                            Notification::make()
                                ->title('Lokasi Sudah Ada')
                                ->body('Titik koordinat ini sudah terdaftar sebagai lokasi tambang di sistem.')
                                ->danger()
                                ->send();

                            return;
                        }

                        MiningLocation::create([
                            'name' => $data['name'],
                            'latitude' => $record->latitude,
                            'longitude' => $record->longitude,
                            'status' => 'illegal', // Laporan masyarakat dianggap ilegal sampai ada pembuktian izin
                            'district_id' => $data['district_id'],
                            'description' => $data['description'],
                        ]);

                        $record->update(['status' => ReportStatusEnum::VERIFIED]);

                        Notification::make()
                            ->title('Lokasi Tambang Berhasil Dibuat')
                            ->body('Laporan telah terverifikasi dan titik baru telah ditambahkan ke peta.')
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                //
            ]);
    }
}
