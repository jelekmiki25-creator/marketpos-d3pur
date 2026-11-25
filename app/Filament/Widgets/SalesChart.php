<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class SalesChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Penjualan 7 Hari Terakhir';

    protected function getData(): array
    {
        $sales = [];

        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {

            $date = Carbon::now()->subDays($i);

            $labels[] = $date->format('d M');

            $data[] = Sale::whereDate(
                'created_at',
                $date->format('Y-m-d')
            )->sum('total');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Penjualan',
                    'data' => $data,
                ],
            ],

            'labels' => $labels,
        ];
    }


    protected function getType(): string
    {
        return 'line';
    }
}