<?php

namespace App\Filament\Widgets;

use App\Models\Report;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class LocationReportsChart extends ChartWidget
{
    protected static ?string $heading = 'Laporan Berdasarkan Lokasi';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $data = Report::query()
            ->join('locations', 'reports.id_location', '=', 'locations.id')
            ->select('locations.name_location as location', DB::raw('count(*) as count'))
            ->groupBy('locations.name_location')
            ->limit(5) // Batasi 6 lokasi teratas agar chart tidak terlalu ramai
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Laporan per Lokasi',
                    'data' => $data->map(fn ($item) => $item->count)->all(),
                    'backgroundColor' => [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)',
                    ],
                ],
            ],
            'labels' => $data->map(fn ($item) => $item->location)->all(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}