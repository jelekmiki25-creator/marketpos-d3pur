<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller
{
    public function print($id)
    {
        $sale = Sale::with([
            'user',
            'details.product',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('receipt.print-sale', compact('sale'));

        // Tinggi otomatis mengikuti jumlah barang
        $height = 230 + ($sale->details->count() * 28);

        $pdf->setPaper([0, 0, 164, $height], 'portrait');

        return $pdf->stream('Struk-'.$sale->invoice.'.pdf');
    }
}