<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        // Determine date range for summary stats
        $range = $request->get('range', '30');
        if ($range == 'custom') {
            $startDate = Carbon::parse($request->get('start_date', Carbon::now()->subDays(30)));
            $endDate = Carbon::parse($request->get('end_date', Carbon::now()));
        } else {
            $endDate = Carbon::now();
            $startDate = Carbon::now()->subDays((int)$range);
        }

        // Previous period for comparison
        $previousStartDate = (clone $startDate)->subDays($startDate->diffInDays($endDate));
        $previousEndDate = (clone $startDate)->subDay();

        // Revenue and transactions
        $totalRevenue = Sale::whereBetween('sale_date', [$startDate, $endDate])->sum('total_amount');
        $totalTransactions = Sale::whereBetween('sale_date', [$startDate, $endDate])->count();
        $averageOrderValue = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        // Previous period revenue for comparison
        $previousRevenue = Sale::whereBetween('sale_date', [$previousStartDate, $previousEndDate])->sum('total_amount');

        // Net profit (simplified: revenue – cost of goods sold from stock batches)
        $items = SaleItem::whereHas('sale', function($q) use ($startDate, $endDate) {
            $q->whereBetween('sale_date', [$startDate, $endDate]);
        })->get();
        $cogs = 0;
        foreach ($items as $item) {
            $batch = $item->product->stockBatches()
                ->where('expiry_date', '>=', Carbon::now())
                ->orderBy('expiry_date')
                ->first();
            if ($batch) {
                $cogs += $batch->cost_price * $item->quantity;
            }
        }
        $netProfit = $totalRevenue - $cogs;

        // ========== CHART DATA (independent of filter) ==========
        // 1. Weekly sales (this week, grouped by day of week)
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();
        $weekLabels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $weekData = [];
        foreach ($weekLabels as $index => $dayName) {
            $dayOfWeek = $index + 1; // Carbon dayOfWeek: Mon=1, Tue=2, ... Sun=7
            $total = Sale::whereBetween('sale_date', [$weekStart, $weekEnd])
                ->whereRaw('DAYOFWEEK(sale_date) = ?', [$dayOfWeek])
                ->sum('total_amount');
            $weekData[] = $total;
        }
        $weeklySales = [
            'labels' => $weekLabels,
            'datasets' => [[
                'label' => 'Revenue (UGX)',
                'data' => $weekData,
                'borderColor' => '#10B981',
                'backgroundColor' => 'rgba(16,185,129,0.1)',
                'tension' => 0.4,
                'fill' => true,
            ]]
        ];

        // 2. Monthly sales (this month, grouped by day of month)
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();
        $daysInMonth = $monthStart->daysInMonth;
        $monthLabels = range(1, $daysInMonth);
        $monthData = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::now()->startOfMonth()->setDay($day);
            $total = Sale::whereDate('sale_date', $date)->sum('total_amount');
            $monthData[] = $total;
        }
        $monthlySales = [
            'labels' => $monthLabels,
            'datasets' => [[
                'label' => 'Revenue (UGX)',
                'data' => $monthData,
                'borderColor' => '#3B82F6',
                'backgroundColor' => 'rgba(59,130,246,0.1)',
                'tension' => 0.4,
                'fill' => true,
            ]]
        ];

        // Top selling products
        $topProducts = SaleItem::whereHas('sale', function($q) use ($startDate, $endDate) {
            $q->whereBetween('sale_date', [$startDate, $endDate]);
        })
            ->selectRaw('product_id, sum(quantity) as total_quantity, sum(subtotal) as total_revenue')
            ->groupBy('product_id')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->with('product')
            ->get()
            ->map(function($item) {
                return [
                    'name' => $item->product->name,
                    'generic_name' => $item->product->generic_name,
                    'total_quantity' => $item->total_quantity,
                    'total_revenue' => $item->total_revenue,
                ];
            });

        // Low stock and expiring products alerts
        $lowStockCount = Product::where('quantity', '<=', 50)->count();
        $lowStockProducts = Product::where('quantity', '<=', 50)->take(5)->get();
        $expiringCount = Product::whereBetween('expiry_date', [Carbon::now(), Carbon::now()->addMonths(5)])->count();
        $expiringProducts = Product::whereBetween('expiry_date', [Carbon::now(), Carbon::now()->addMonths(5)])->take(5)->get();

        // AJAX request (for chart toggles)
        if ($request->ajax()) {
            return response()->json([
                'week' => $weeklySales,
                'month' => $monthlySales,
            ]);
        }

        return view('admin.reports.sales', compact(
            'startDate', 'endDate', 'totalRevenue', 'previousRevenue',
            'totalTransactions', 'averageOrderValue', 'netProfit',
            'weeklySales', 'monthlySales', 'topProducts',
            'lowStockCount', 'lowStockProducts', 'expiringCount', 'expiringProducts'
        ));
    }
}
