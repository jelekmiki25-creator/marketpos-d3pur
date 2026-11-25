<?php

namespace App\Filament\Resources\SaleResource\Pages;

use App\Filament\Resources\SaleResource;
use App\Models\Sale;
use Filament\Resources\Pages\Page;

class PrintSale extends Page
{
    protected static string $resource = SaleResource::class;

    protected static string $view = 'filament.resources.sale-resource.pages.print-sale';


    public Sale $sale;


    public function mount($record)
    {
        $this->sale = Sale::with([
            'details.product',
            'user'
        ])->findOrFail($record);
    }
}