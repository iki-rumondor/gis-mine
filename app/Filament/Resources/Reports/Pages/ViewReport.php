<?php

namespace App\Filament\Resources\Reports\Pages;

use App\Enums\ReportStatusEnum;
use App\Filament\Resources\Reports\ReportResource;
use App\Models\BlockedReporter;
use App\Models\Report;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewReport extends ViewRecord
{
    protected static string $resource = ReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->label('Setujui Laporan')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->hidden(fn (Report $record): bool => $record->status !== ReportStatusEnum::PENDING)
                ->action(function (Report $record) {
                    $record->update(['status' => ReportStatusEnum::VERIFIED]);
                    Notification::make()
                        ->title('Laporan disetujui')
                        ->success()
                        ->send();
                })
                ->requiresConfirmation(),

            Action::make('block')
                ->label('Blokir Pelapor')
                ->icon('heroicon-o-no-symbol')
                ->color('danger')
                ->action(function (Report $record) {
                    // Block by Contact
                    BlockedReporter::firstOrCreate(
                        ['identifier' => $record->contact],
                        ['type' => 'contact', 'reason' => 'Diblokir karena laporan tidak valid/spam']
                    );

                    // Block by IP if exists
                    if ($record->reporter_ip) {
                        BlockedReporter::firstOrCreate(
                            ['identifier' => $record->reporter_ip],
                            ['type' => 'ip', 'reason' => 'Diblokir karena laporan tidak valid/spam']
                        );
                    }

                    $record->update(['status' => ReportStatusEnum::REJECTED]);

                    Notification::make()
                        ->title('Pelapor berhasil diblokir')
                        ->danger()
                        ->send();
                })
                ->requiresConfirmation()
                ->modalHeading('Blokir Pelapor?')
                ->modalDescription('Pelapor dengan nomor kontak dan IP ini tidak akan bisa mengirim laporan lagi di masa mendatang.'),
        ];
    }
}
