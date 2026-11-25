<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;


class ExcelController extends Controller
{

    public function export()
    {

        $sales = Sale::with('details.product')
            ->latest()
            ->get();


        $spreadsheet = new Spreadsheet();


        $sheet = $spreadsheet->getActiveSheet();


        $sheet->setCellValue('A1', 'D3 TokoPur');
        $sheet->setCellValue('A2', 'Laporan Penjualan');


        $sheet->setCellValue('A4', 'Invoice');
        $sheet->setCellValue('B4', 'Tanggal');
        $sheet->setCellValue('C4', 'Total');
        $sheet->setCellValue('D4', 'Bayar');
        $sheet->setCellValue('E4', 'Kembalian');


        $row = 5;


        foreach($sales as $sale)
        {

            $sheet->setCellValue(
                'A'.$row,
                $sale->invoice
            );


            $sheet->setCellValue(
                'B'.$row,
                $sale->created_at->format('d-m-Y')
            );


            $sheet->setCellValue(
                'C'.$row,
                $sale->total
            );


            $sheet->setCellValue(
                'D'.$row,
                $sale->paid
            );


            $sheet->setCellValue(
                'E'.$row,
                $sale->change
            );


            $row++;

        }



        foreach(range('A','E') as $column)
        {
            $sheet->getColumnDimension($column)
                ->setAutoSize(true);
        }



        $writer = new Xlsx($spreadsheet);



        return new StreamedResponse(function() use ($writer){

            $writer->save('php://output');

        },200,[

            'Content-Type'=>
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

            'Content-Disposition'=>
            'attachment;filename="laporan-penjualan.xlsx"'

        ]);

    }

}