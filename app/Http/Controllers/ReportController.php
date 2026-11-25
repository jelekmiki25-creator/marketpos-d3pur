<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $start = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $end = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfMonth();

        $sales = Sale::with(['user', 'details.product'])
            ->whereBetween('created_at', [$start, $end])
            ->latest()
            ->get();

        $totalTransactions = $sales->count();

        $totalRevenue = $sales->sum('total');

        $totalItems = $sales->sum(function ($sale) {
            return $sale->details->sum('qty');
        });

        $totalCost = $sales->sum(function ($sale) {
            return $sale->details->sum(function ($detail) {
                return ($detail->product->purchase_price ?? 0) * $detail->qty;
            });
        });

        $totalProfit = $totalRevenue - $totalCost;

        return view('reports.sales', compact(
            'sales',
            'start',
            'end',
            'totalTransactions',
            'totalRevenue',
            'totalItems',
            'totalCost',
            'totalProfit'
        ));
    }
}