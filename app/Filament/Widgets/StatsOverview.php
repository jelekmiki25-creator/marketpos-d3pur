<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Sale;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make(
                'Total Penjualan',
                'Rp ' . number_format(
                    Sale::sum('total'),
                    0,
                    ',',
                    '.'
                )
            )
                ->description('Total omzet')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make(
                'Total Transaksi',
                Sale::count()
            )
                ->description('Semua transaksi')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary'),

            Stat::make(
                'Total Produk',
                Product::count()
            )
                ->description('Produk tersedia')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),

            Stat::make(
                'Stok Menipis',
                Product::where('stock', '<=', 5)->count()
            )
                ->description('Produk stok ≤ 5')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),

        ];
    }
}