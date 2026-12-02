<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Sale;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        $totalProduk = Product::count();
        $totalTransaksi = Sale::count();
        $totalPendapatan = Sale::sum('total');
        $stokMenipis = Product::where('stock', '<=', 5)->count();

        return [

            Stat::make('Total Produk', $totalProduk)
                ->description('Jumlah produk')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),

            Stat::make('Total Transaksi', $totalTransaksi)
                ->description('Seluruh transaksi')
                ->descriptionIcon('heroicon-m-receipt-percent')
                ->color('success'),

            Stat::make(
                'Total Pendapatan',
                'Rp ' . number_format($totalPendapatan, 0, ',', '.')
            )
                ->description('Pendapatan keseluruhan')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),

            Stat::make('Stok Menipis', $stokMenipis)
                ->description('Stok ≤ 5')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),

        ];
    }
}