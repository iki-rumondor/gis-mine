<?php

namespace App\Filament\Widgets;

use App\Models\MiningLocation;
use App\Models\MiningPermit;
use App\Models\Report;
use App\Models\Zone;
use Filament\Support\Colors\Color;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MiningStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Lokasi Tambang', MiningLocation::count())
                ->description('Terdaftar dalam sistem')
                ->descriptionIcon('heroicon-m-map-pin')
                ->color('primary'),
            Stat::make('Tambang Berizin (Legal)', MiningLocation::where('status', 'legal')->count())
                ->description('Memiliki izin aktif')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
            Stat::make('Tambang Ilegal', MiningLocation::where('status', 'illegal')->count())
                ->description('Perlu tindak lanjut')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
            Stat::make('Laporan Masuk', Report::count())
                ->description('Total laporan masyarakat')
                ->descriptionIcon('heroicon-m-megaphone')
                ->color('warning'),
        ];
    }
}
