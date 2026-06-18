<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic counts
        $totalProducts = Product::count();
        $newProductsThisMonth = Product::whereMonth('created_at', Carbon::now()->month)->count();

        // Today's sales
        $todaySales = Sale::whereDate('sale_date', Carbon::today())->sum('total_amount');
        $todaySalesCount = Sale::whereDate('sale_date', Carbon::today())->count();

        // Low stock alerts (≤50 units)
        $lowStockCount = Product::where('quantity', '<=', 50)->count();
        $lowStockProducts = Product::where('quantity', '<=', 50)->take(5)->get();

        // Expiring products alerts (within 5 months)
        $expiringCount = Product::whereBetween('expiry_date', [Carbon::now(), Carbon::now()->addMonths(5)])->count();
        $expiringProducts = Product::whereBetween('expiry_date', [Carbon::now(), Carbon::now()->addMonths(5)])
            ->orderBy('expiry_date')
            ->take(5)
            ->get();

        // Recent sales (last 10)
        $recentSales = Sale::with('items.product')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Recently added products (last 5)
        $recentProducts = Product::orderBy('created_at', 'desc')->take(5)->get();

        // Chart data for last 7 days
        $salesData = [
            'labels' => [],
            'values' => []
        ];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $salesData['labels'][] = $date->format('D');
            $salesData['values'][] = Sale::whereDate('sale_date', $date)->sum('total_amount');
        }

        // Month-to-Date Revenue (MTD)
        $monthToDateRevenue = Sale::whereMonth('sale_date', Carbon::now()->month)
            ->whereYear('sale_date', Carbon::now()->year)
            ->sum('total_amount');

        // Dummy trends (you can replace with real comparisons later)
        $trends = [
            'total_products' => 4.2,
            'today_sales'    => 12.5,
            'low_stock'      => 3,
        ];

        // Dummy category mix (replace with actual data from your sales/categories)
        $categoryMix = [
            'labels' => ['Antibiotics', 'Painkillers', 'Vitamins', 'Antimalarials', 'Other'],
            'values' => [35, 25, 20, 12, 8],
            'colors' => ['#10B981', '#3B82F6', '#F59E0B', '#EF4444', '#6B7280']
        ];

        return view('admin.dashboard.index', compact(
            'totalProducts',
            'newProductsThisMonth',
            'todaySales',
            'todaySalesCount',
            'lowStockCount',
            'lowStockProducts',
            'expiringCount',
            'expiringProducts',
            'recentSales',
            'recentProducts',
            'salesData',
            'trends',
            'categoryMix',
            'monthToDateRevenue'   // <-- add this
        ));
    }
}
