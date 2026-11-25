<?php

namespace App\Services;

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;


class PrinterService
{

    public function printSale($sale)
    {

        try {

           $connector = new WindowsPrintConnector(
    "RPP02N"
);

            $printer = new Printer($connector);


            $printer->setJustification(
                Printer::JUSTIFY_CENTER
            );


            $printer->text(
                "D3 TokoPur\n"
            );

            $printer->text(
                "====================\n"
            );


            $printer->setJustification(
                Printer::JUSTIFY_LEFT
            );


            $printer->text(
                "Invoice : ".$sale->invoice."\n"
            );


            $printer->text(
                "Tanggal : ".$sale->created_at."\n"
            );


            $printer->text(
                "--------------------\n"
            );


            foreach($sale->details as $detail)
            {

                $printer->text(
                    $detail->product->name."\n"
                );


                $printer->text(
                    $detail->qty.
                    " x ".
                    number_format($detail->price).
                    "\n"
                );

            }


            $printer->text(
                "--------------------\n"
            );


            $printer->text(
                "TOTAL : Rp ".
                number_format($sale->total).
                "\n"
            );


            $printer->text(
                "BAYAR : Rp ".
                number_format($sale->paid).
                "\n"
            );


            $printer->text(
                "KEMBALI : Rp ".
                number_format($sale->change).
                "\n"
            );


            $printer->text(
                "\nTerima Kasih\n"
            );


            $printer->cut();


            $printer->close();


        } catch (\Exception $e) {

            throw $e;

        }

    }

}