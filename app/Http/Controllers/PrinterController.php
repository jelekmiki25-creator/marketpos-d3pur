<?php

namespace App\Http\Controllers;


use App\Models\Sale;
use App\Services\PrinterService;


class PrinterController extends Controller
{


    public function print($id)
    {

        $sale = Sale::with(
            'details.product'
        )
        ->findOrFail($id);



        $printer = new PrinterService();


        $printer->printSale($sale);



        return back()
        ->with(
            'success',
            'Struk berhasil dicetak'
        );

    }


}