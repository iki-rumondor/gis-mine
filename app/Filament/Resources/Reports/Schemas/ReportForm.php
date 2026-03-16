<?php

namespace App\Filament\Resources\Reports\Schemas;

use App\Enums\ReportStatusEnum;
use Filament\Actions\Action;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class ReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('reporter_name')
                    ->label('Nama Pelapor'),
                TextEntry::make('contact')
                    ->label('Kontak'),
                TextEntry::make('reporter_ip')
                    ->label('Alamat IP'),
                TextEntry::make('status')
                    ->label('Status')
                    ->color(fn (ReportStatusEnum $state): string => $state->color())
                    ->formatStateUsing(fn (ReportStatusEnum $state): string => $state->label())
                    ->badge(),
                TextEntry::make('latitude')
                    ->label('Latitude'),
                TextEntry::make('longitude')
                    ->label('Longitude'),

                ViewEntry::make('location_map')
                    ->label('Visualisasi Lokasi')
                    ->view('filament.reports.map-viewer')
                    ->columnSpanFull(),

                TextEntry::make('description')
                    ->label('Deskripsi Laporan')
                    ->columnSpanFull(),
                ImageEntry::make('photo_path')
                    ->label('Foto Bukti')
                    ->disk('public')
                    ->columnSpanFull()
                    ->extraImgAttributes([
                        'class' => 'cursor-zoom-in rounded-lg shadow-sm border border-gray-200 dark:border-white/10 transition hover:opacity-90',
                        'style' => 'max-height: 240px; width: auto; object-fit: cover;',
                    ])
                    ->action(
                        Action::make('viewPhoto')
                            ->modalHeading('Pratinjau Foto Bukti')
                            ->modalContent(fn ($record) => new HtmlString('
                                <div class="flex justify-center p-2">
                                    <img src="' . Storage::disk('public')->url($record->photo_path) . '"
                                         class="rounded-xl shadow-2xl max-w-full h-auto border-4 border-white dark:border-gray-800" />
                                </div>
                            '))
                            ->modalFooterActions([])
                            ->modalWidth('4xl')
                    ),
            ]);
    }
}
