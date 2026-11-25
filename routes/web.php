
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ExcelController;
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BarcodeController;

use App\Filament\Pages\LaporanLabaRugi;
use Barryvdh\DomPDF\Facade\Pdf;


// ======================================
// EXPORT PDF LAPORAN LABA RUGI
// ======================================

Route::get('/admin/laporan-laba-rugi/export-pdf', function () {

    abort_unless(Auth::check(), 403);

    $startDate = request('startDate')
        ?: now()->startOfMonth()->toDateString();

    $endDate = request('endDate')
        ?: now()->toDateString();

    // Ambil data laporan
    $page = app(LaporanLabaRugi::class);

    $report = $page->calculateReport($startDate, $endDate);

    // Buat PDF
    $pdf = Pdf::loadView(
        'filament.pages.laporan-laba-rugi-pdf',
        [
            'report' => $report,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]
    );

    return $pdf->download('laporan-laba-rugi.pdf');

})->middleware('auth')->name('laporan-laba-rugi.pdf');


// ======================================
// BARCODE
// ======================================

Route::get('/barcode/{id}', [BarcodeController::class, 'generate'])
    ->name('barcode.print');


// ======================================
// LAPORAN PENJUALAN
// ======================================

Route::get('/reports/sales', [ReportController::class, 'sales'])
    ->name('reports.sales');


// ======================================
// TEST PRINTER
// ======================================

Route::get('/test-print', function () {
    return 'Route berhasil';
});


// ======================================
// PRINT SALE
// ======================================

Route::get('/sale/print/{id}', [PrinterController::class, 'print'])
    ->name('sale.print');


// ======================================
// EXPORT EXCEL
// ======================================

Route::get('/laporan/excel', [ExcelController::class, 'export'])
    ->name('laporan.excel');


// ======================================
// PDF LAPORAN
// ======================================

Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])
    ->name('laporan.pdf');


// ======================================
// RECEIPT
// ======================================

Route::get('/receipt/{id}', [ReceiptController::class, 'print'])
    ->name('receipt.print');


// ======================================
// HOME
// ======================================

Route::get('/', function () {
    return view('welcome');
});
