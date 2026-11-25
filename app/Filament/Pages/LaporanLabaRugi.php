<?php

namespace App\Filament\Pages;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Expense;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanLabaRugi extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Laporan Laba Rugi';

    // Menu berdiri sendiri, tepat setelah Laporan Penjualan
    protected static ?string $navigationGroup = null;

    protected static ?int $navigationSort = -91;

    protected static ?string $title = 'Laporan Laba Rugi';

    protected static string $view = 'filament.pages.laporan-laba-rugi';

    public $startDate;
    public $endDate;

    // Form biaya operasional
    public $expenseDate;
    public $expenseCategory = 'Listrik';
    public $expenseDescription;
    public $expenseAmount;

    // Data untuk edit biaya
    public $editingExpenseId = null;

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->toDateString();
        $this->endDate = now()->toDateString();
        $this->expenseDate = now()->toDateString();
    }

    protected function getPeriode(): array
    {
        $start = $this->startDate ?: now()->startOfMonth()->toDateString();
        $end = $this->endDate ?: now()->toDateString();

        if ($start > $end) {
            [$start, $end] = [$end, $start];
        }

        return [$start, $end];
    }

    public function getReportData(): array
    {
        return $this->calculateReport(...$this->getPeriode());
    }

    public function calculateReport($start, $end): array
    {
        $totalPenjualan = Sale::query()
            ->whereDate('created_at', '>=', $start)
            ->whereDate('created_at', '<=', $end)
            ->sum('total');

        $hpp = SaleDetail::query()
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->whereDate('sales.created_at', '>=', $start)
            ->whereDate('sales.created_at', '<=', $end)
            ->whereNotNull('sale_details.purchase_price')
            ->selectRaw(
                'COALESCE(SUM(sale_details.qty * sale_details.purchase_price), 0) as total_hpp'
            )
            ->value('total_hpp');

        $detailTanpaHpp = SaleDetail::query()
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->whereDate('sales.created_at', '>=', $start)
            ->whereDate('sales.created_at', '<=', $end)
            ->whereNull('sale_details.purchase_price')
            ->count();

        $biayaOperasional = Expense::query()
            ->whereDate('expense_date', '>=', $start)
            ->whereDate('expense_date', '<=', $end)
            ->sum('amount');

        $labaKotor = $totalPenjualan - $hpp;
        $labaBersih = $labaKotor - $biayaOperasional;

        return [
            'totalPenjualan' => (float) $totalPenjualan,
            'hpp' => (float) $hpp,
            'labaKotor' => (float) $labaKotor,
            'biayaOperasional' => (float) $biayaOperasional,
            'labaBersih' => (float) $labaBersih,
            'detailTanpaHpp' => (int) $detailTanpaHpp,
        ];
    }

    // Mengambil daftar biaya sesuai periode laporan
    public function getExpenses()
    {
        [$start, $end] = $this->getPeriode();

        return Expense::query()
            ->whereDate('expense_date', '>=', $start)
            ->whereDate('expense_date', '<=', $end)
            ->latest('expense_date')
            ->get();
    }

    // Menyimpan biaya operasional baru
    public function saveExpense(): void
    {
        $validated = $this->validate([
            'expenseDate' => ['required', 'date'],
            'expenseCategory' => ['required', 'string', 'max:100'],
            'expenseDescription' => ['required', 'string', 'max:255'],
            'expenseAmount' => ['required', 'numeric', 'min:1'],
        ]);

        $expense = new Expense();
        $expense->expense_date = $validated['expenseDate'];
        $expense->category = $validated['expenseCategory'];
        $expense->description = $validated['expenseDescription'];
        $expense->amount = $validated['expenseAmount'];
        $expense->user_id = Auth::id();
        $expense->save();

        $this->resetExpenseForm();

        $this->dispatch('expense-saved');

        $this->dispatch('notify', message: 'Biaya operasional berhasil disimpan.');
    }

    // Memuat data biaya untuk diedit
    public function editExpense($id): void
    {
        $expense = Expense::findOrFail($id);

        $this->editingExpenseId = $expense->id;
        $this->expenseDate = $expense->expense_date;
        $this->expenseCategory = $expense->category;
        $this->expenseDescription = $expense->description;
        $this->expenseAmount = $expense->amount;
    }

    // Memperbarui biaya operasional
    public function updateExpense(): void
    {
        $validated = $this->validate([
            'expenseDate' => ['required', 'date'],
            'expenseCategory' => ['required', 'string', 'max:100'],
            'expenseDescription' => ['required', 'string', 'max:255'],
            'expenseAmount' => ['required', 'numeric', 'min:1'],
        ]);

        $expense = Expense::findOrFail($this->editingExpenseId);

        $expense->expense_date = $validated['expenseDate'];
        $expense->category = $validated['expenseCategory'];
        $expense->description = $validated['expenseDescription'];
        $expense->amount = $validated['expenseAmount'];
        $expense->save();

        $this->resetExpenseForm();

        $this->dispatch('expense-saved');
    }

    // Menghapus biaya operasional
    public function deleteExpense($id): void
    {
        Expense::findOrFail($id)->delete();

        if ($this->editingExpenseId == $id) {
            $this->resetExpenseForm();
        }
    }

    // Membatalkan edit dan mengosongkan form
    public function resetExpenseForm(): void
    {
        $this->editingExpenseId = null;
        $this->expenseDate = now()->toDateString();
        $this->expenseCategory = 'Listrik';
        $this->expenseDescription = '';
        $this->expenseAmount = '';
        $this->resetValidation();
    }
}
