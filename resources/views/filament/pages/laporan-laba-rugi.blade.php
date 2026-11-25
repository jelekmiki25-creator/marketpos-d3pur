
<x-filament-panels::page>
    @php
        $report = $this->getReportData();

        $rupiah = fn ($value) => 'Rp ' . number_format(
            (float) $value, 0, ',', '.'
        );
    @endphp

    <div class="space-y-6">

        {{-- JUDUL --}}
        <div>
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                Laporan Laba Rugi Toko D3 Pur
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Ringkasan penjualan dan biaya operasional
            </p>
        </div>

        {{-- FILTER PERIODE --}}
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200 dark:bg-gray-900 dark:ring-gray-700 print:hidden">
            <h3 class="mb-4 font-semibold">Pilih Periode Laporan</h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium">Tanggal Mulai</label>
                    <input type="date" wire:model.live="startDate"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">Tanggal Akhir</label>
                    <input type="date" wire:model.live="endDate"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800">
                </div>
            </div>
        </div>

        {{-- KARTU RINGKASAN --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl p-4 text-white shadow"
                style="background:linear-gradient(135deg,#93c5fd,#2563eb,#1e40af)">
                <p class="text-xs text-blue-50">Total Penjualan</p>
                <h3 class="mt-2 text-lg font-bold">{{ $rupiah($report['totalPenjualan']) }}</h3>
            </div>

            <div class="rounded-xl p-4 text-white shadow"
                style="background:linear-gradient(135deg,#93c5fd,#2563eb,#1e40af)">
                <p class="text-xs text-blue-50">Harga Pokok Penjualan (HPP)</p>
                <h3 class="mt-2 text-lg font-bold">{{ $rupiah($report['hpp']) }}</h3>
            </div>

            <div class="rounded-xl p-4 text-white shadow"
                style="background:linear-gradient(135deg,#93c5fd,#2563eb,#1e40af)">
                <p class="text-xs text-blue-50">Biaya Operasional</p>
                <h3 class="mt-2 text-lg font-bold">{{ $rupiah($report['biayaOperasional']) }}</h3>
            </div>

            <div class="rounded-xl p-4 text-white shadow"
                style="background:linear-gradient(135deg,#93c5fd,#2563eb,#1e40af)">
                <p class="text-xs text-blue-50">Laba Bersih</p>
                <h3 class="mt-2 text-lg font-bold">{{ $rupiah($report['labaBersih']) }}</h3>
            </div>
        </div>

        {{-- FORM BIAYA OPERASIONAL --}}
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200 dark:bg-gray-900 dark:ring-gray-700 print:hidden">
            <h3 class="mb-4 text-lg font-bold">
                {{ $editingExpenseId ? 'Edit Biaya Operasional' : 'Tambah Biaya Operasional' }}
            </h3>

            <form wire:submit="{{ $editingExpenseId ? 'updateExpense' : 'saveExpense' }}"
                class="space-y-4">

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Tanggal Pengeluaran</label>
                        <input type="date" wire:model="expenseDate"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-800">
                        @error('expenseDate') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium">Kategori</label>
                        <select wire:model="expenseCategory"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-800">
                            <option value="Listrik">Listrik</option>
                            <option value="Air">Air</option>
                            <option value="Transportasi">Transportasi</option>
                            <option value="Sewa">Sewa</option>
                            <option value="Gaji">Gaji</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                        @error('expenseCategory') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium">Keterangan</label>
                        <input type="text" wire:model="expenseDescription"
                            placeholder="Contoh: Pembayaran listrik toko"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-800">
                        @error('expenseDescription') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium">Jumlah Biaya (Rp)</label>
                        <input type="number" min="1" wire:model="expenseAmount"
                            placeholder="Masukkan jumlah biaya"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-800">
                        @error('expenseAmount') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="submit"
                        class="rounded-lg px-5 py-2.5 text-sm font-semibold text-white"
                        style="background:linear-gradient(135deg,#60a5fa,#2563eb)">
                        {{ $editingExpenseId ? 'Simpan Perubahan' : 'Tambah Biaya' }}
                    </button>

                    @if ($editingExpenseId)
                        <button type="button" wire:click="resetExpenseForm"
                            class="rounded-lg bg-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-700">
                            Batal Edit
                        </button>
                    @endif
                </div>
            </form>
        </div>

        {{-- TABEL BIAYA OPERASIONAL --}}
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200 dark:bg-gray-900 dark:ring-gray-700">
            <div class="border-b border-gray-200 p-5 dark:border-gray-700">
                <h3 class="font-bold">Daftar Biaya Operasional</h3>
                <p class="mt-1 text-xs text-gray-500">
                    Pengeluaran pada periode yang dipilih
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-blue-50 dark:bg-gray-800">
                        <tr>
                            <th class="p-3 text-left">No</th>
                            <th class="p-3 text-left">Tanggal</th>
                            <th class="p-3 text-left">Kategori</th>
                            <th class="p-3 text-left">Keterangan</th>
                            <th class="p-3 text-right">Jumlah Biaya</th>
                            <th class="p-3 text-center print:hidden">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($this->getExpenses() as $index => $expense)
                            <tr class="border-b border-gray-100 dark:border-gray-700">
                                <td class="p-3">{{ $index + 1 }}</td>
                                <td class="p-3">
                                    {{ \Carbon\Carbon::parse($expense->expense_date)->format('d-m-Y') }}
                                </td>
                                <td class="p-3">{{ $expense->category }}</td>
                                <td class="p-3">{{ $expense->description }}</td>
                                <td class="p-3 text-right font-medium">
                                    {{ $rupiah($expense->amount) }}
                                </td>
                                <td class="p-3 print:hidden">
                                    <div class="flex justify-center gap-2">
                                        <button type="button"
                                            wire:click="editExpense({{ $expense->id }})"
                                            class="rounded-md bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                            Edit
                                        </button>

                                        <button type="button"
                                            wire:click="deleteExpense({{ $expense->id }})"
                                            wire:confirm="Yakin ingin menghapus biaya operasional ini?"
                                            class="rounded-md bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-5 text-center text-gray-500">
                                    Belum ada biaya operasional pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- RINCIAN LABA RUGI --}}
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200 dark:bg-gray-900 dark:ring-gray-700">
            <div class="border-b border-gray-200 p-5 dark:border-gray-700">
                <h3 class="text-lg font-bold">Rincian Perhitungan Laba Rugi</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-blue-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-5 py-3 text-left">Keterangan</th>
                            <th class="px-5 py-3 text-right">Jumlah</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr>
                            <td class="p-4">Total Penjualan</td>
                            <td class="p-4 text-right">{{ $rupiah($report['totalPenjualan']) }}</td>
                        </tr>
                        <tr>
                            <td class="p-4">Harga Pokok Penjualan (HPP)</td>
                            <td class="p-4 text-right">{{ $rupiah($report['hpp']) }}</td>
                        </tr>
                        <tr class="bg-gray-50 font-semibold dark:bg-gray-800">
                            <td class="p-4">Laba Kotor</td>
                            <td class="p-4 text-right">{{ $rupiah($report['labaKotor']) }}</td>
                        </tr>
                        <tr>
                            <td class="p-4">Biaya Operasional</td>
                            <td class="p-4 text-right">{{ $rupiah($report['biayaOperasional']) }}</td>
                        </tr>
                        <tr class="bg-blue-50 font-bold dark:bg-gray-800">
                            <td class="p-4">Laba Bersih</td>
                            <td class="p-4 text-right text-blue-700 dark:text-blue-300">
                                {{ $rupiah($report['labaBersih']) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PERINGATAN HPP --}}
        @if ($report['detailTanpaHpp'] > 0)
            <div class="rounded-lg border border-yellow-300 bg-yellow-50 p-4 text-sm text-yellow-800">
                Peringatan: Terdapat {{ $report['detailTanpaHpp'] }}
                detail transaksi yang belum memiliki data harga modal.
                Perhitungan laba belum sepenuhnya akurat.
            </div>
        @endif

        {{-- TOMBOL CETAK --}}
        <div class="flex justify-end gap-3 print:hidden">
            <button type="button" onclick="window.print()"
                class="rounded-lg px-5 py-2.5 text-sm font-semibold text-white"
                style="background:linear-gradient(135deg,#60a5fa,#2563eb)">
                Cetak Laporan
            </button>

            <a href="{{ route('laporan-laba-rugi.pdf', [
                'startDate' => $startDate,
                'endDate' => $endDate
            ]) }}"
                class="rounded-lg px-5 py-2.5 text-sm font-semibold text-white"
                style="background:linear-gradient(135deg,#3b82f6,#1e40af)">
                Export PDF
            </a>
        </div>

    </div>

    <style>
        @media print {
            body {
                background: white !important;
            }

            .fi-sidebar,
            .fi-topbar,
            .print\:hidden {
                display: none !important;
            }

            .fi-main {
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</x-filament-panels::page>
