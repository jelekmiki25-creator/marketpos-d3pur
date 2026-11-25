
<div class="p-5 space-y-5">

    {{-- HEADER --}}
    <div>
        <h1 class="text-xl font-bold text-gray-800">
            Laporan Penjualan Toko D3 Pur
        </h1>
        <p class="text-xs text-gray-500 mt-1">
            Ringkasan data penjualan berdasarkan periode
        </p>
    </div>

    {{-- FILTER TANGGAL DAN TOMBOL --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex flex-wrap items-end gap-3">

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">
                    Tanggal Mulai
                </label>
                <input
                    type="date"
                    wire:model.live="tanggalMulai"
                    class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">
                    Tanggal Akhir
                </label>
                <input
                    type="date"
                    wire:model.live="tanggalAkhir"
                    class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <a
                href="{{ route('laporan.pdf', [
                    'tanggalMulai' => $tanggalMulai,
                    'tanggalAkhir' => $tanggalAkhir
                ]) }}"
                target="_blank"
                class="inline-flex items-center rounded-lg px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:opacity-90"
                style="background:linear-gradient(135deg,#60a5fa,#2563eb)"
            >
                Cetak PDF
            </a>

            <a
                href="{{ route('laporan.excel') }}"
                class="inline-flex items-center rounded-lg px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:opacity-90"
                style="background:linear-gradient(135deg,#3b82f6,#1e40af)"
            >
                Export Excel
            </a>

        </div>
    </div>

    {{-- KARTU RINGKASAN --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

        {{-- TOTAL PENJUALAN --}}
        <div
            class="rounded-xl p-4 text-white shadow-md"
            style="background:linear-gradient(135deg,#93c5fd 0%,#3b82f6 55%,#1d4ed8 100%)"
        >
            <p class="text-xs font-medium tracking-wide text-blue-50">
                Total Penjualan
            </p>

            <h2 class="text-lg font-bold mt-2">
                Rp {{ number_format($this->getTotalPendapatan(), 0, ',', '.') }}
            </h2>

            <p class="text-[10px] text-blue-100 mt-1">
                Total seluruh penjualan
            </p>
        </div>

        {{-- JUMLAH TRANSAKSI --}}
        <div
            class="rounded-xl p-4 text-white shadow-md"
            style="background:linear-gradient(135deg,#93c5fd 0%,#3b82f6 55%,#1d4ed8 100%)"
        >
            <p class="text-xs font-medium tracking-wide text-blue-50">
                Jumlah Transaksi
            </p>

            <h2 class="text-lg font-bold mt-2">
                {{ $this->getTotalTransaksi() }}
            </h2>

            <p class="text-[10px] text-blue-100 mt-1">
                Total transaksi tercatat
            </p>
        </div>

        {{-- RATA-RATA PENJUALAN --}}
        <div
            class="rounded-xl p-4 text-white shadow-md"
            style="background:linear-gradient(135deg,#93c5fd 0%,#3b82f6 55%,#1d4ed8 100%)"
        >
            <p class="text-xs font-medium tracking-wide text-blue-50">
                Rata-rata Penjualan
            </p>

            <h2 class="text-lg font-bold mt-2">
                Rp {{ number_format($this->getRataRataPenjualan(), 0, ',', '.') }}
            </h2>

            <p class="text-[10px] text-blue-100 mt-1">
                Rata-rata setiap transaksi
            </p>
        </div>

    </div>

    {{-- GRAFIK PENJUALAN --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="mb-4">
            <h2 class="text-base font-bold text-gray-800">
                Grafik Penjualan
            </h2>
            <p class="text-xs text-gray-500 mt-1">
                Grafik penjualan harian berdasarkan periode
            </p>
        </div>

        <div style="height:300px; position:relative;">
            <canvas id="grafikPenjualan"></canvas>
        </div>
    </div>

    {{-- TABEL PENJUALAN --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">

        <div class="mb-4">
            <h2 class="text-base font-bold text-gray-800">
                Data Penjualan
            </h2>
            <p class="text-xs text-gray-500 mt-1">
                Daftar transaksi penjualan Toko D3 Pur
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead>
                    <tr class="bg-blue-50 text-blue-900">
                        <th class="p-3 font-semibold">No</th>
                        <th class="p-3 font-semibold">Tanggal</th>
                        <th class="p-3 font-semibold">Invoice</th>
                        <th class="p-3 font-semibold">Total</th>
                        <th class="p-3 font-semibold">Pembayaran</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($this->getDataPenjualan() as $index => $sale)
                        <tr class="border-b border-gray-100 hover:bg-blue-50/50">

                            <td class="p-3 text-gray-700">
                                {{ $index + 1 }}
                            </td>

                            <td class="p-3 text-gray-700">
                                {{ $sale->created_at->format('d-m-Y') }}
                            </td>

                            <td class="p-3 font-medium text-gray-700">
                                {{ $sale->invoice }}
                            </td>

                            <td class="p-3 font-semibold text-gray-800">
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </td>

                            <td class="p-3 text-gray-700">
                                Rp {{ number_format($sale->paid, 0, ',', '.') }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-5 text-center text-gray-500">
                                Belum ada data penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>

{{-- GRAFIK CHART.JS --}}
@once
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endonce

@script
<script>
    let grafikPenjualan = null;

    function buatGrafikPenjualan() {
        const canvas = document.getElementById('grafikPenjualan');

        if (!canvas || typeof Chart === 'undefined') {
            return;
        }

        if (grafikPenjualan) {
            grafikPenjualan.destroy();
        }

        const labels = @json($this->getLabelGrafik());
        const dataPenjualan = @json($this->getNilaiGrafik());

        grafikPenjualan = new Chart(canvas, {
            type: 'line',

            data: {
                labels: labels,

                datasets: [{
                    label: 'Total Penjualan',
                    data: dataPenjualan,

                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(59, 130, 246, 0.15)',

                    borderWidth: 3,
                    pointBackgroundColor: '#1d4ed8',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,

                    fill: true,
                    tension: 0.35
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            usePointStyle: true,
                            font: {
                                size: 11
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    },

                    x: {
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    }

    buatGrafikPenjualan();

    $wire.on('refresh-chart', () => {
        buatGrafikPenjualan();
    });
</script>
@endscript
