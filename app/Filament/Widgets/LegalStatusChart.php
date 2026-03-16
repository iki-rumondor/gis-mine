<?php

namespace App\Filament\Widgets;

use App\Models\MiningLocation;
use Filament\Widgets\ChartWidget;

class LegalStatusChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Distribusi Status Tambang';

    protected  ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $legalCount = MiningLocation::where('status', 'legal')->count();
        $illegalCount = MiningLocation::where('status', 'illegal')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Status Tambang',
                    'data' => [$legalCount, $illegalCount],
                    'backgroundColor' => [
                        '#10b981', // success (legal)
                        '#f43f5e', // danger (illegal)
                    ],
                ],
            ],
            'labels' => ['Berizin (Legal)', 'Ilegal'],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
