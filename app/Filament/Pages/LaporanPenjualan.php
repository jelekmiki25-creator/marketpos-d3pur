<?php

namespace App\Filament\Pages;

use App\Models\Sale;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class LaporanPenjualan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Laporan Penjualan';

    protected static ?string $navigationGroup = null;

    protected static ?int $navigationSort = -92;

    protected static ?string $title = 'Laporan Penjualan';

    protected static string $view = 'filament.pages.laporan-penjualan';

    public $tanggalMulai;

    public $tanggalAkhir;

    public function mount(): void
    {
        $this->tanggalMulai = now()->startOfMonth()->format('Y-m-d');
        $this->tanggalAkhir = now()->format('Y-m-d');
    }

    // Mengambil periode laporan
    protected function getPeriode(): array
    {
        $mulai = $this->tanggalMulai ?: now()->startOfMonth()->format('Y-m-d');
        $akhir = $this->tanggalAkhir ?: now()->format('Y-m-d');

        if ($mulai > $akhir) {
            [$mulai, $akhir] = [$akhir, $mulai];
        }

        return [
            $mulai . ' 00:00:00',
            $akhir . ' 23:59:59',
        ];
    }

    // Mengambil data penjualan
    public function getDataPenjualan()
    {
        return Sale::query()
            ->whereBetween('created_at', $this->getPeriode())
            ->latest('created_at')
            ->get();
    }

    // Total transaksi
    public function getTotalTransaksi(): int
    {
        return $this->getDataPenjualan()->count();
    }

    // Total pendapatan
    public function getTotalPendapatan()
    {
        return $this->getDataPenjualan()->sum('total');
    }

    // Rata-rata penjualan
    public function getRataRataPenjualan()
    {
        $jumlah = $this->getTotalTransaksi();

        if ($jumlah === 0) {
            return 0;
        }

        return $this->getTotalPendapatan() / $jumlah;
    }

    // Data grafik penjualan harian
    public function getGrafikPenjualan()
    {
        return Sale::query()
            ->selectRaw('DATE(created_at) as tanggal')
            ->selectRaw('SUM(total) as total_penjualan')
            ->whereBetween('created_at', $this->getPeriode())
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('tanggal')
            ->get();
    }

    // Label grafik
    public function getLabelGrafik(): array
    {
        return $this->getGrafikPenjualan()
            ->pluck('tanggal')
            ->map(fn ($tanggal) => date('d-m-Y', strtotime($tanggal)))
            ->toArray();
    }

    // Nilai grafik
    public function getNilaiGrafik(): array
    {
        return $this->getGrafikPenjualan()
            ->pluck('total_penjualan')
            ->map(fn ($total) => (float) $total)
            ->toArray();
    }
}
