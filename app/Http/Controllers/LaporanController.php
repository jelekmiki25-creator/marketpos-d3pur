<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{

    public function pdf(Request $request)
    {

        $mulai = $request->tanggalMulai;

        $akhir = $request->tanggalAkhir;


        $penjualan = Sale::whereBetween('created_at', [

            $mulai . ' 00:00:00',

            $akhir . ' 23:59:59'

        ])
        ->latest()
        ->get();



        $pdf = Pdf::loadView('laporan.pdf', [

            'penjualan' => $penjualan,

            'mulai' => $mulai,

            'akhir' => $akhir

        ]);



        return $pdf->stream('laporan-penjualan.pdf');

    }

}