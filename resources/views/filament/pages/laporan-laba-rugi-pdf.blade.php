
<x-filament-panels::page>
    @php
        $report = $this->getReportData();
        $expenses = $this->getExpenses();

        $rupiah = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
    @endphp

    <div class="space-y-6">

        {{-- FILTER PERIODE --}}
        <div class="rounded-xl border border-blue-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-blue-800">
                Filter Periode Laporan
            </h2>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-700">
                        Tanggal Mulai
                    </label>
                    <input type="date"
                        wire:model.live="startDate"
                        class="w-full rounded-lg border border-blue-300 focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-700">
                        Tanggal Akhir
                    </label>
                    <input type="date"
                        wire:model.live="endDate"
                        class="w-full rounded-lg border border-blue-300 focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div class="flex items-end">
                    <a href="{{ route('laporan-laba-rugi.pdf', [
                        'tanggalMulai' => $startDate,
                        'tanggalAkhir' => $endDate
                    ]) }}"
                       target="_blank"
                       class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-center font-semibold text-white hover:bg-blue-700">
                        Cetak PDF
                    </a>
                </div>
            </div>
        </div>

        {{-- KARTU RINGKASAN --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 p-5 text-white shadow">
                <p class="text-sm font-medium">Total Penjualan</p>
                <h3 class="mt-2 text-xl font-bold">
                    {{ $rupiah($report['totalPenjualan']) }}
                </h3>
            </div>

            <div class="rounded-xl bg-gradient-to-r from-sky-600 to-sky-500 p-5 text-white shadow">
                <p class="text-sm font-medium">Harga Pokok Penjualan (HPP)</p>
                <h3 class="mt-2 text-xl font-bold">
                    {{ $rupiah($report['hpp']) }}
                </h3>
            </div>

            <div class="rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-500 p-5 text-white shadow">
                <p class="text-sm font-medium">Biaya Operasional</p>
                <h3 class="mt-2 text-xl font-bold">
                    {{ $rupiah($report['biayaOperasional']) }}
                </h3>
            </div>

            <div class="rounded-xl bg-gradient-to-r from-blue-800 to-blue-600 p-5 text-white shadow">
                <p class="text-sm font-medium">Laba Bersih</p>
                <h3 class="mt-2 text-xl font-bold">
                    {{ $rupiah($report['labaBersih']) }}
                </h3>
            </div>

        </div>

        {{-- FORM BIAYA OPERASIONAL --}}
        <div class="rounded-xl border border-blue-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-blue-800">
                {{ $editingExpenseId ? 'Edit Biaya Operasional' : 'Tambah Biaya Operasional' }}
            </h2>

            <form wire:submit="{{ $editingExpenseId ? 'updateExpense' : 'saveExpense' }}"
                  class="grid grid-cols-1 gap-4 md:grid-cols-2">

                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-700">
                        Tanggal Pengeluaran
                    </label>
                    <input type="date"
                        wire:model="expenseDate"
                        required
                        class="w-full rounded-lg border border-blue-300 focus:border-blue-600 focus:ring-blue-600">
                    @error('expenseDate')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-700">
                        Kategori
                    </label>
                    <select wire:model="expenseCategory"
                        required
                        class="w-full rounded-lg border border-blue-300 focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Pilih Kategori</option>
                        <option value="Listrik">Listrik</option>
                        <option value="Air">Air</option>
                        <option value="Transportasi">Transportasi</option>
                        <option value="Sewa">Sewa</option>
                        <option value="Gaji">Gaji</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    @error('expenseCategory')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-700">
                        Keterangan
                    </label>
                    <input type="text"
                        wire:model="expenseDescription"
                        placeholder="Masukkan keterangan biaya"
                        required
                        class="w-full rounded-lg border border-blue-300 focus:border-blue-600 focus:ring-blue-600">
                    @error('expenseDescription')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-700">
                        Jumlah Biaya
                    </label>
                    <input type="number"
                        wire:model="expenseAmount"
                        min="1"
                        placeholder="Masukkan jumlah biaya"
                        required
                        class="w-full rounded-lg border border-blue-300 focus:border-blue-600 focus:ring-blue-600">
                    @error('expenseAmount')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-2 md:col-span-2">
                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white hover:bg-blue-700">
                        {{ $editingExpenseId ? 'Update Biaya' : 'Simpan Biaya' }}
                    </button>

                    @if ($editingExpenseId)
                        <button type="button"
                            wire:click="resetExpenseForm"
                            class="rounded-lg bg-gray-500 px-5 py-2.5 font-semibold text-white hover:bg-gray-600">
                            Batal
                        </button>
                    @endif
                </div>
            </form>
        </div>

        {{-- TABEL BIAYA OPERASIONAL --}}
        <div class="overflow-hidden rounded-xl border border-blue-200 bg-white shadow-sm">
            <div class="bg-blue-700 px-5 py-4">
                <h2 class="text-lg font-bold text-white">
                    Data Biaya Operasional
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-4 py-3">Jumlah Biaya</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-blue-200 bg-blue-50">
                        @forelse ($expenses as $index => $expense)
                            <tr class="transition hover:bg-blue-100">
                                <td class="px-4 py-3 text-gray-700">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-4 py-3 text-gray-700">
                                    {{ \Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 font-medium text-blue-800">
                                    {{ $expense->category }}
                                </td>
                                <td class="px-4 py-3 text-gray-700">
                                    {{ $expense->description }}
                                </td>
                                <td class="px-4 py-3 font-semibold text-blue-800">
                                    {{ $rupiah($expense->amount) }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-center gap-2">
                                        <button type="button"
                                            wire:click="editExpense({{ $expense->id }})"
                                            class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">
                                            Edit
                                        </button>

                                        <button type="button"
                                            wire:click="deleteExpense({{ $expense->id }})"
                                            wire:confirm="Yakin ingin menghapus biaya ini?"
                                            class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"
                                    class="px-4 py-8 text-center font-medium text-blue-700">
                                    Belum ada data biaya operasional.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PERHITUNGAN LABA RUGI --}}
        <div class="overflow-hidden rounded-xl border border-blue-200 bg-white shadow-sm">
            <div class="bg-blue-700 px-5 py-4">
                <h2 class="text-lg font-bold text-white">
                    Rincian Laporan Laba Rugi
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-5 py-3">No</th>
                            <th class="px-5 py-3">Keterangan</th>
                            <th class="px-5 py-3 text-right">Jumlah</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-blue-200 bg-blue-50">
                        <tr class="transition hover:bg-blue-100">
                            <td class="px-5 py-3">1</td>
                            <td class="px-5 py-3 font-medium text-gray-800">
                                Total Penjualan
                            </td>
                            <td class="px-5 py-3 text-right font-semibold text-blue-800">
                                {{ $rupiah($report['totalPenjualan']) }}
                            </td>
                        </tr>

                        <tr class="transition hover:bg-blue-100">
                            <td class="px-5 py-3">2</td>
                            <td class="px-5 py-3 font-medium text-gray-800">
                                Harga Pokok Penjualan (HPP)
                            </td>
                            <td class="px-5 py-3 text-right font-semibold text-blue-800">
                                {{ $rupiah($report['hpp']) }}
                            </td>
                        </tr>

                        <tr class="bg-blue-100 transition hover:bg-blue-200">
                            <td class="px-5 py-3">3</td>
                            <td class="px-5 py-3 font-bold text-blue-900">
                                Laba Kotor
                            </td>
                            <td class="px-5 py-3 text-right font-bold text-blue-900">
                                {{ $rupiah($report['labaKotor']) }}
                            </td>
                        </tr>

                        <tr class="transition hover:bg-blue-100">
                            <td class="px-5 py-3">4</td>
                            <td class="px-5 py-3 font-medium text-gray-800">
                                Biaya Operasional
                            </td>
                            <td class="px-5 py-3 text-right font-semibold text-blue-800">
                                {{ $rupiah($report['biayaOperasional']) }}
                            </td>
                        </tr>

                        <tr class="bg-blue-700 text-white">
                            <td class="px-5 py-4">5</td>
                            <td class="px-5 py-4 font-bold">
                                LABA BERSIH
                            </td>
                            <td class="px-5 py-4 text-right text-lg font-bold">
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
                <strong>Perhatian:</strong>
                Terdapat {{ $report['detailTanpaHpp'] }} detail transaksi yang belum memiliki
                data harga beli. Perhitungan HPP dan laba bersih mungkin belum akurat.
            </div>
        @endif

        {{-- TOMBOL CETAK --}}
        <div class="flex justify-end">
            <button type="button"
                onclick="window.print()"
                class="rounded-lg bg-blue-700 px-5 py-2.5 font-semibold text-white hover:bg-blue-800">
                Cetak Halaman
            </button>
        </div>

    </div>
</x-filament-panels::page>
