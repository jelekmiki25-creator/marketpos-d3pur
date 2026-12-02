
<x-filament-panels::page>

<style>
    .marketpos-tabs {
        display: flex;
        justify-content: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .marketpos-tab {
        min-width: 190px;
        padding: 14px 25px;
        border-radius: 12px;
        color: white !important;
        font-weight: 700;
        background: linear-gradient(135deg, #08285f, #1766a8);
        box-shadow: 0 4px 10px rgba(8,40,95,.2);
        transition: .2s;
    }

    .marketpos-tab:hover {
        background: linear-gradient(135deg, #3989dc, #75b8f5);
        transform: translateY(-2px);
    }

    .marketpos-tab.active {
        background: linear-gradient(135deg, #3989dc, #08285f);
        outline: 2px solid #75b8f5;
    }

    .marketpos-product-image {
        width: 100%;
        height: 160px;
        object-fit: contain;
        background: white;
        border-radius: 10px;
        margin-bottom: 12px;
    }

    .marketpos-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .marketpos-table th {
        background: #104783;
        color: white;
        padding: 13px;
        text-align: left;
        white-space: nowrap;
    }

    .marketpos-table td {
        padding: 13px;
        border-bottom: 1px solid #e5e7eb;
        color: #1f2937;
        vertical-align: middle;
    }

    .marketpos-table tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    .marketpos-table tbody tr:hover {
        background: #eff6ff;
    }

    .marketpos-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 13px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        color: white !important;
        text-decoration: none !important;
        transition: .2s;
        white-space: nowrap;
    }

    .marketpos-action-detail {
        background: #2563eb;
    }

    .marketpos-action-detail:hover {
        background: #1d4ed8;
    }

    .marketpos-action-print {
        background: #16a34a;
    }

    .marketpos-action-print:hover {
        background: #15803d;
    }

    .marketpos-action svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }
</style>

{{-- TAB MENU --}}
<div class="marketpos-tabs">

    <button
        type="button"
        wire:click="$set('activeTab', 'kasir')"
        class="marketpos-tab {{ $activeTab === 'kasir' ? 'active' : '' }}">
        🛒 Kasir
    </button>

    <button
        type="button"
        wire:click="$set('activeTab', 'riwayat')"
        class="marketpos-tab {{ $activeTab === 'riwayat' ? 'active' : '' }}">
        📋 Riwayat Transaksi
    </button>

</div>

{{-- NOTIFIKASI --}}
@if (session()->has('success'))
    <div class="mb-4 rounded-xl bg-green-100 p-4 font-semibold text-green-800">
        {{ session('success') }}
    </div>
@endif

@if (session()->has('error'))
    <div class="mb-4 rounded-xl bg-red-100 p-4 font-semibold text-red-800">
        {{ session('error') }}
    </div>
@endif

{{-- TAB KASIR --}}
@if ($activeTab === 'kasir')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- PRODUK --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- SCANNER --}}
        <div class="rounded-2xl bg-white p-6 shadow-lg">

            <div class="flex items-center gap-3 mb-2">
                <div class="text-2xl">📷</div>
                <h2 class="text-xl font-bold text-gray-900">
                    Scan Barcode
                </h2>
            </div>

            <p class="text-sm text-gray-600 mb-4">
                Arahkan barcode produk ke kamera laptop.
            </p>

            <div
                wire:ignore
                id="barcode-reader"
                class="w-full rounded-xl overflow-hidden border-2 border-blue-300"
                style="min-height:300px; background:#111827;">
            </div>

            <div
                id="scanner-status"
                class="mt-3 text-center font-semibold text-gray-900">
                Menyiapkan kamera...
            </div>

            <button
                type="button"
                id="restart-scanner"
                style="background-color:#2563eb !important;color:white !important;"
                class="mt-3 w-full rounded-lg p-3 font-bold">
                🔄 Aktifkan Ulang Kamera
            </button>

            {{-- BARCODE MANUAL --}}
            <div class="mt-5">
                <label class="block font-bold text-gray-900 mb-2">
                    Barcode Manual
                </label>

                <input
                    type="text"
                    wire:model="barcode"
                    wire:keydown.enter="scanBarcode"
                    placeholder="Masukkan barcode lalu tekan Enter"
                    class="w-full rounded-lg border-2 border-gray-300 p-3 text-gray-900">
            </div>

        </div>

        {{-- DAFTAR PRODUK --}}
        <div class="rounded-2xl bg-white p-6 shadow-lg">

            <div class="flex items-center gap-3 mb-5">
                <div class="text-2xl">📦</div>
                <h2 class="text-xl font-bold text-gray-900">
                    Daftar Produk
                </h2>
            </div>

            <input
                type="text"
                wire:model.live="search"
                placeholder="Cari nama produk atau barcode..."
                class="w-full rounded-lg border-2 border-gray-300 p-3 text-gray-900 mb-5">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                @forelse($this->products as $product)

                    <div class="rounded-xl border-2 border-gray-200 p-5 bg-gray-50">

                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="marketpos-product-image">
                        @else
                            <div class="marketpos-product-image flex items-center justify-center">
                                <span class="text-gray-400">
                                    📦 Tidak ada foto
                                </span>
                            </div>
                        @endif

                        <h3 class="text-lg font-bold text-gray-900">
                            {{ $product->name }}
                        </h3>

                        <p class="text-sm text-gray-600 mt-2">
                            Barcode:
                            <span class="font-semibold">
                                {{ $product->barcode }}
                            </span>
                        </p>

                        <p class="text-sm text-gray-600">
                            Stok:
                            <span class="font-semibold">
                                {{ $product->stock }}
                            </span>
                        </p>

                        <p class="text-lg font-bold text-blue-700 mt-3">
                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                        </p>

                        <button
                            type="button"
                            wire:click="addToCart({{ $product->id }})"
                            style="background-color:#2563eb !important;color:white !important;"
                            class="mt-4 w-full rounded-lg px-4 py-3 font-bold shadow hover:opacity-90">
                            + Tambah ke Keranjang
                        </button>

                    </div>

                @empty

                    <div class="col-span-full text-center py-10 text-gray-500">
                        Produk tidak ditemukan.
                    </div>

                @endforelse

            </div>
        </div>

    </div>

    {{-- KERANJANG --}}
    <div>

        <div class="rounded-2xl bg-white p-6 shadow-lg">

            <div class="flex items-center gap-3">
                <div class="text-2xl">🛒</div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Keranjang
                </h2>
            </div>

            <hr class="my-5">

            @forelse($cart as $index => $item)

                <div class="border-b py-4">

                    <div class="flex justify-between gap-3">
                        <span class="font-bold text-gray-900">
                            {{ $item['name'] }}
                        </span>

                        <button
                            type="button"
                            wire:click="removeCart({{ $index }})"
                            class="text-red-600 font-bold">
                            ✕
                        </button>
                    </div>

                    <div class="flex justify-between items-center mt-3">

                        <div class="flex items-center">

                            <button
                                type="button"
                                wire:click="decreaseQty({{ $index }})"
                                style="background-color:#e5e7eb !important;color:#111827 !important;"
                                class="px-3 py-1 rounded font-bold">
                                −
                            </button>

                            <span class="mx-4 font-bold text-gray-900">
                                {{ $item['qty'] }}
                            </span>

                            <button
                                type="button"
                                wire:click="increaseQty({{ $index }})"
                                style="background-color:#e5e7eb !important;color:#111827 !important;"
                                class="px-3 py-1 rounded font-bold">
                                +
                            </button>

                        </div>

                        <span class="font-bold text-gray-900">
                            Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                        </span>

                    </div>

                </div>

            @empty

                <p class="text-center text-gray-500 py-8">
                    Keranjang kosong
                </p>

            @endforelse

            <hr class="my-5">

            <div class="flex justify-between text-xl font-bold text-gray-900">
                <span>Total</span>
                <span>
                    Rp {{ number_format($this->total, 0, ',', '.') }}
                </span>
            </div>

            <input
                type="number"
                wire:model.live="paid"
                placeholder="Uang bayar"
                class="mt-5 w-full rounded-lg border-2 border-gray-300 p-3 text-gray-900">

            <div class="mt-4 font-bold text-gray-900">
                Kembalian:
                Rp {{ number_format($this->change, 0, ',', '.') }}
            </div>

            <button
                type="button"
                wire:click="checkout"
                wire:loading.attr="disabled"
                wire:target="checkout"
                style="background-color:#22c55e !important;color:white !important;"
                class="mt-6 w-full py-3 rounded-xl font-bold text-lg shadow hover:opacity-90">
                💰 Bayar Sekarang
            </button>

        </div>

    </div>

</div>

@endif

{{-- TAB RIWAYAT TRANSAKSI --}}
@if ($activeTab === 'riwayat')

<div class="rounded-2xl bg-white p-6 shadow-lg">

    <div class="flex flex-wrap justify-between items-center gap-3 mb-5">

        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Riwayat Transaksi
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Daftar seluruh transaksi penjualan.
            </p>
        </div>

    </div>

    {{-- PENCARIAN --}}
    <input
        type="text"
        wire:model.live.debounce.500ms="searchInvoice"
        placeholder="Cari nomor invoice..."
        class="w-full rounded-lg border-2 border-gray-300 p-3 text-gray-900 mb-5">

    <div class="overflow-x-auto">

        <table class="marketpos-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Kembalian</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($this->sales as $sale)

                    <tr>

                        <td>
                            {{ $this->sales->firstItem() + $loop->index }}
                        </td>

                        <td class="font-semibold">
                            {{ $sale->invoice }}
                        </td>

                        <td>
                            {{ $sale->user?->name ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($sale->total, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($sale->paid, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($sale->change, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $sale->created_at?->format('d-m-Y H:i') }}
                        </td>

                        {{-- TOMBOL DETAIL DAN CETAK STRUK --}}
                        <td class="whitespace-nowrap">

                            <div class="flex items-center gap-2">

                                {{-- DETAIL --}}
                                <a
                                    href="{{ route('filament.admin.resources.sales.view', ['record' => $sale->id]) }}"
                                    class="marketpos-action marketpos-action-detail">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>

                                    Detail
                                </a>

                                {{-- CETAK STRUK --}}
                                <a
                                    href="{{ route('receipt.print', ['id' => $sale->id]) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="marketpos-action marketpos-action-print">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M6 14h12v7H6zM18 12h.01"/>
                                    </svg>

                                    Cetak Struk
                                </a>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center py-8 text-gray-500">
                            Belum ada transaksi.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-5">
        {{ $this->sales->links() }}
    </div>

</div>

@endif

{{-- LIBRARY BARCODE --}}
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
(function () {

    if (window.marketPosScannerInitialized) {
        return;
    }

    window.marketPosScannerInitialized = true;

    let scanner = null;
    let starting = false;
    let scanLocked = false;
    let lastBarcode = '';
    let lastScanTime = 0;

    const formats = [
        Html5QrcodeSupportedFormats.EAN_13,
        Html5QrcodeSupportedFormats.EAN_8,
        Html5QrcodeSupportedFormats.UPC_A,
        Html5QrcodeSupportedFormats.UPC_E,
        Html5QrcodeSupportedFormats.CODE_128,
        Html5QrcodeSupportedFormats.CODE_39,
        Html5QrcodeSupportedFormats.ITF,
        Html5QrcodeSupportedFormats.CODABAR
    ];

    function status(message) {
        const element = document.getElementById('scanner-status');

        if (element) {
            element.innerText = message;
        }
    }

    async function prosesBarcode(barcode) {

        barcode = String(barcode).trim();

        if (!barcode || scanLocked) {
            return;
        }

        const now = Date.now();

        if (
            barcode === lastBarcode &&
            now - lastScanTime < 2000
        ) {
            return;
        }

        scanLocked = true;
        lastBarcode = barcode;
        lastScanTime = now;

        status('Barcode terbaca: ' + barcode);

        try {

            const reader = document.getElementById('barcode-reader');
            const root = reader?.closest('[wire\\:id]');
            const element = root || document.querySelector('[wire\\:id]');

            if (!element || !window.Livewire) {
                throw new Error('Komponen Livewire tidak ditemukan.');
            }

            const component = Livewire.find(
                element.getAttribute('wire:id')
            );

            if (!component) {
                throw new Error('Komponen Kasir tidak ditemukan.');
            }

            await component.call('setBarcode', barcode);

            status('Produk berhasil diproses. Siap scan lagi.');

        } catch (error) {

            console.error('Kesalahan barcode:', error);

            status('Barcode terbaca, tetapi gagal diproses.');

        }

        setTimeout(function () {
            scanLocked = false;
            status('Kamera aktif — arahkan barcode berikutnya.');
        }, 1200);
    }

    async function jalankanScanner() {

        if (starting || scanner) {
            return;
        }

        const reader = document.getElementById('barcode-reader');

        if (!reader) {
            return;
        }

        if (typeof Html5Qrcode === 'undefined') {
            status('Library barcode belum berhasil dimuat.');
            console.error('Html5Qrcode tidak ditemukan.');
            return;
        }

        starting = true;
        status('Menghubungkan kamera...');

        try {

            scanner = new Html5Qrcode('barcode-reader', {
                formatsToSupport: formats,
                verbose: true
            });

            const cameras = await Html5Qrcode.getCameras();

            if (!cameras || cameras.length === 0) {
                throw new Error('Kamera tidak ditemukan.');
            }

            const selectedCamera =
    cameras.find(camera =>
        /back|rear|environment|belakang/i.test(camera.label)
    ) || cameras[cameras.length - 1];

            console.log('Daftar kamera:', cameras);
            console.log('Kamera dipilih:', selectedCamera.label);

         await scanner.start(
    selectedCamera.id,
                {
                    fps: 10,
                    disableFlip: false
                },
                function (decodedText) {
                    prosesBarcode(decodedText);
                },
                function () {
                    // Error pembacaan per frame diabaikan.
                }
            );

            status('Kamera aktif — arahkan barcode ke kamera.');

            console.log('MarketPOS scanner berhasil aktif.');

   } catch (error) {
    console.error('Gagal membuka kamera:', error);
    status(
        'Kamera gagal: ' +
        error.name +
        ' - ' +
        error.message
    );
}

            if (scanner) {
                try {
                    if (scanner.isScanning) {
                        await scanner.stop();
                    }

                    await scanner.clear();

                } catch (e) {
                    console.error(e);
                }
            }

            scanner = null;

        } finally {
            starting = false;
        }
    }

    async function hentikanScanner() {

        if (scanner) {
            try {
                if (scanner.isScanning) {
                    await scanner.stop();
                }

                await scanner.clear();

            } catch (error) {
                console.log('Pembersihan scanner:', error);
            }

            scanner = null;
        }

        starting = false;
    }

    async function ulangiScanner() {

        if (starting) {
            return;
        }

        await hentikanScanner();

        scanLocked = false;
        lastBarcode = '';
        lastScanTime = 0;

        jalankanScanner();
    }

    function pasangTombol() {

        const button = document.getElementById('restart-scanner');

        if (button && !button.dataset.ready) {
            button.dataset.ready = '1';

            button.addEventListener('click', function () {
                ulangiScanner();
            });
        }
    }

    function mulai() {

        const reader = document.getElementById('barcode-reader');

        if (!reader) {
            return;
        }

        pasangTombol();
        jalankanScanner();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', mulai, {
            once: true
        });
    } else {
        mulai();
    }

    document.addEventListener('livewire:navigated', function () {

        hentikanScanner();

        setTimeout(function () {
            mulai();
        }, 700);

    });

    document.addEventListener('livewire:init', function () {

        Livewire.hook('morph.updated', () => {

            const reader = document.getElementById('barcode-reader');

            if (!reader && scanner) {
                hentikanScanner();
            }

            if (reader && !scanner && !starting) {
                setTimeout(mulai, 300);
            }

        });

    });

})();
</script>

</x-filament-panels::page>
