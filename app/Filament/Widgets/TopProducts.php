<?php

namespace App\Filament\Widgets;

use App\Models\SaleDetail;
use Filament\Widgets\Widget;

class TopProducts extends Widget
{
    protected static string $view = 'filament.widgets.top-products';


    public function getTopProducts()
    {
        return SaleDetail::selectRaw(
                'product_id, SUM(qty) as total_qty'
            )
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();
    }
}