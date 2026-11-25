
<x-filament-panels::page>
    @php
        $jumlahProduk = \App\Models\Product::count();
        $stokBarang = \App\Models\Product::sum('stock');
        $jumlahTransaksi = \App\Models\Sale::count();
        $totalPenjualan = \App\Models\Sale::sum('total');

        $tanggalMulai = \Illuminate\Support\Carbon::today()->subDays(6);

        $penjualanHarian = \App\Models\Sale::query()
            ->whereDate('created_at', '>=', $tanggalMulai)
            ->selectRaw('DATE(created_at) as tanggal, SUM(total) as total')
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $namaHari = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        $grafik = collect(range(0, 6))->map(function ($hari) use (
            $tanggalMulai,
            $penjualanHarian,
            $namaHari
        ) {
            $tanggal = $tanggalMulai->copy()->addDays($hari);

            return [
                'label' => $namaHari[$tanggal->format('l')],
                'nilai' => (float) ($penjualanHarian[$tanggal->format('Y-m-d')] ?? 0),
            ];
        });

        $maksimum = max(1, $grafik->max('nilai'));
    @endphp

    <style>
        /* LATAR BELAKANG */
        .fi-main {
            background: #edf4ff !important;
        }

        .fi-main-ctn {
            max-width: 100% !important;
        }

        /* SIDEBAR BIRU GELAP GRADASI */
        .fi-sidebar {
            background: linear-gradient(
                180deg,
                #08285f 0%,
                #104783 55%,
                #1766a8 100%
            ) !important;
            border-right: none !important;
        }

        .fi-sidebar-header {
            background: transparent !important;
        }

        .fi-sidebar .fi-logo,
        .fi-sidebar .fi-sidebar-item-label,
        .fi-sidebar .fi-sidebar-group-label,
        .fi-sidebar .fi-icon {
            color: #ffffff !important;
        }

        .fi-sidebar-item a {
            margin: 4px 10px !important;
            border-radius: 10px !important;
            transition: .2s ease;
        }

        .fi-sidebar-item a:hover {
            background: rgba(135, 190, 255, .18) !important;
        }

        .fi-sidebar-item-active a {
            background: linear-gradient(
                90deg,
                #3989dc,
                #75b8f5
            ) !important;
        }

        .fi-sidebar-item-active .fi-sidebar-item-label,
        .fi-sidebar-item-active .fi-icon {
            color: #ffffff !important;
        }

        /* TOPBAR */
        .fi-topbar {
            background: #ffffff !important;
            border-bottom: 1px solid #dceaff !important;
        }

        /* BANNER SELAMAT DATANG */
        .welcome-banner {
            position: relative;
            overflow: hidden;
            min-height: 190px;
            padding: 35px 38px;
            border-radius: 20px;
            color: white;
            background: linear-gradient(
                110deg,
                #08285f 0%,
                #1255a0 55%,
                #69a9e8 100%
            );
            box-shadow: 0 9px 25px rgba(8, 40, 95, .18);
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .welcome-label {
            color: #dceeff !important;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .welcome-name {
            margin-top: 9px;
            color: #ffffff !important;
            font-size: 34px;
            line-height: 1.2;
            font-weight: 800;
        }

        .welcome-description {
            margin-top: 12px;
            color: #e6f2ff !important;
            font-size: 15px;
        }

        .welcome-decoration {
            position: absolute;
            right: 35px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,.15);
            font-size: 70px;
            font-weight: 900;
            z-index: 1;
        }

        /* KARTU FITUR */
        .stat-card {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 23px;
            background: linear-gradient(
                145deg,
                #ffffff 0%,
                #f3f8ff 100%
            );
            border: 1px solid #d8e8fb;
            border-radius: 17px;
            box-shadow: 0 4px 16px rgba(20, 65, 130, .07);
            transition: .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(20, 65, 130, .13);
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 56px;
            height: 56px;
            border-radius: 15px;
            background: linear-gradient(
                145deg,
                #dceeff,
                #a9d2fa
            );
            color: #246db5;
        }

        .stat-icon svg {
            width: 29px;
            height: 29px;
        }

        .stat-title {
            color: #345b86;
            font-size: 14px;
            font-weight: 600;
        }

        .stat-number {
            margin-top: 5px;
            color: #123e70;
            font-size: 28px;
            font-weight: 800;
        }

        .stat-description {
            margin-top: 4px;
            color: #7d9cbd;
            font-size: 12px;
        }

        /* KARTU GRAFIK */
        .chart-card {
            padding: 25px;
            background: linear-gradient(
                145deg,
                #ffffff,
                #f5f9ff
            );
            border: 1px solid #d8e8fb;
            border-radius: 17px;
            box-shadow: 0 4px 16px rgba(20, 65, 130, .07);
        }

        .chart-bar {
            width: 100%;
            max-width: 55px;
            min-height: 4px;
            border-radius: 8px 8px 0 0;
            background: linear-gradient(
                180deg,
                #9bcdf9 0%,
                #438bd5 55%,
                #175ba5 100%
            );
        }

        @media (max-width: 640px) {
            .welcome-banner {
                padding: 28px 22px;
            }

            .welcome-name {
                font-size: 27px;
            }

            .welcome-decoration {
                right: 15px;
                font-size: 45px;
            }

            .stat-card {
                padding: 17px;
            }
        }
    </style>

    <div class="space-y-6">

        <!-- BANNER SELAMAT DATANG -->
        <div class="welcome-banner">
            <div class="welcome-content">
                <p class="welcome-label">
                    SELAMAT DATANG
                </p>

                <h2 class="welcome-name">
                    Admin!
                </h2>

                <p class="welcome-description">
                    Kelola toko Anda dengan mudah dan efisien.
                </p>
            </div>

            <div class="welcome-decoration">
                D3 PUR
            </div>
        </div>

        <!-- KARTU INFORMASI -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <!-- JUMLAH PRODUK -->
            <div class="stat-card">
                <div class="stat-icon">
                    <x-heroicon-o-cube />
                </div>

                <div>
                    <p class="stat-title">Jumlah Produk</p>

                    <p class="stat-number">
                        {{ number_format($jumlahProduk, 0, ',', '.') }}
                    </p>

                    <p class="stat-description">
                        Produk terdaftar
                    </p>
                </div>
            </div>

            <!-- STOK BARANG -->
            <div class="stat-card">
                <div class="stat-icon">
                    <x-heroicon-o-archive-box />
                </div>

                <div>
                    <p class="stat-title">Stok Barang</p>

                    <p class="stat-number">
                        {{ number_format($stokBarang, 0, ',', '.') }}
                    </p>

                    <p class="stat-description">
                        Total persediaan barang
                    </p>
                </div>
            </div>

            <!-- TRANSAKSI -->
            <div class="stat-card">
                <div class="stat-icon">
                    <x-heroicon-o-shopping-cart />
                </div>

                <div>
                    <p class="stat-title">Transaksi</p>

                    <p class="stat-number">
                        {{ number_format($jumlahTransaksi, 0, ',', '.') }}
                    </p>

                    <p class="stat-description">
                        Total transaksi tersimpan
                    </p>
                </div>
            </div>

            <!-- INFORMASI PENJUALAN -->
            <div class="stat-card">
                <div class="stat-icon">
                    <x-heroicon-o-banknotes />
                </div>

                <div>
                    <p class="stat-title">Informasi Penjualan</p>

                    <p class="stat-number" style="font-size: 21px;">
                        Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                    </p>

                    <p class="stat-description">
                        Total nilai penjualan
                    </p>
                </div>
            </div>

        </div>

        <!-- GRAFIK PENJUALAN -->
        <div class="chart-card">

            <div class="mb-7 flex flex-wrap items-center justify-between gap-3">

                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <x-heroicon-o-chart-bar class="h-6 w-6" />
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-blue-950">
                            Grafik Penjualan
                        </h3>

                        <p class="text-xs text-blue-500">
                            Ringkasan penjualan harian
                        </p>
                    </div>
                </div>

                <span class="rounded-lg bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-700">
                    7 Hari Terakhir
                </span>

            </div>

            <div
                class="grid grid-cols-7 items-end gap-3 border-b border-blue-100 pb-3"
                style="height: 235px;"
            >

                @foreach ($grafik as $item)
                    <div class="flex h-full flex-col items-center justify-end gap-2">

                        <span class="text-xs font-semibold text-blue-700">
                            {{ $item['nilai'] > 0 ? number_format($item['nilai'] / 1000, 0, ',', '.') . ' rb' : '0' }}
                        </span>

                        <div
                            class="chart-bar"
                            style="height: {{ max(4, ($item['nilai'] / $maksimum) * 145) }}px;"
                        ></div>

                        <span class="text-xs font-medium text-blue-800">
                            {{ $item['label'] }}
                        </span>

                    </div>
                @endforeach

            </div>

            <p class="mt-4 text-xs text-gray-500">
                Data grafik berdasarkan transaksi penjualan yang tersimpan.
            </p>

        </div>

    </div>
</x-filament-panels::page>
