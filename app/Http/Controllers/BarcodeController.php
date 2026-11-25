<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Picqer\Barcode\BarcodeGeneratorPNG;

class BarcodeController extends Controller
{
    public function generate($id)
    {
        $product = Product::findOrFail($id);

        $generator = new BarcodeGeneratorPNG();

        $barcode = base64_encode(
            $generator->getBarcode(
                $product->barcode,
                $generator::TYPE_CODE_128,
                4,
                100
            )
        );

        // Ambil harga jual secara langsung
        $price = $product->selling_price;

        return view('barcode.print', [
            'product' => $product,
            'barcode' => $barcode,
            'price' => $price,
        ]);
    }
}