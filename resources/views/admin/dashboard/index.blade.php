@extends('layouts.app')

@section('title', 'Dashboard - THE MATRIX')

@section('content')
    <div class="p-6 space-y-6">
        <!-- Welcome Banner -->
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}! Here's how MATRIX Pharmacy is performing today.</p>
        </div>

        <!-- Summary Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-matrix-green card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm">Total Products</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalProducts) }}</p>
                    </div>
                    <div class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                        +{{ $trends['total_products'] ?? '0' }}% vs yesterday
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-matrix-blue card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm">Sales Today</p>
                        <p class="text-2xl font-bold text-gray-800">UGX {{ number_format($todaySales) }}</p>
                    </div>
                    <div class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                        +{{ $trends['today_sales'] ?? '0' }}% vs yesterday
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500 card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm">Low Stock Items</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($lowStockCount) }}</p>
                    </div>
                    <div class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                        +{{ $trends['low_stock'] ?? '0' }} vs yesterday
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500 card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm">Total Revenue (MTD)</p>
                        <p class="text-2xl font-bold text-gray-800">UGX {{ number_format($monthToDateRevenue) }}</p>
                    </div>
                    <div class="px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">
                        {{ $trends['total_revenue'] ?? '+8.1%' }} vs last month
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Sales Trend Chart -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Sales Trend</h3>
                        <p class="text-sm text-gray-500">Last 7 days · UGX (thousands)</p>
                    </div>
                    <div class="text-sm text-matrix-green font-semibold">+18.2% WoW</div>
                </div>
                <div class="h-72">
                    <canvas id="salesTrendChart"></canvas>
                </div>
            </div>

            <!-- Category Mix (Dummy Data) -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Category Mix</h3>
                        <p class="text-sm text-gray-500">Sales by category</p>
                    </div>
                </div>
                <div class="space-y-4">
                    @foreach($categoryMix['labels'] as $index => $label)
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full" style="background-color: {{ $categoryMix['colors'][$index] }}"></div>
                                <span class="text-sm text-gray-600">{{ $label }}</span>
                            </div>
                            <span class="text-sm font-medium text-gray-800">{{ $categoryMix['values'][$index] }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Tables Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Sales Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Sales</h3>
                    <a href="{{ route('sales.index') }}" class="text-sm text-matrix-green hover:underline">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <tbody class="divide-y divide-gray-200">
                        @forelse($recentSales as $sale)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    @if($sale->items->first())
                                        {{ $sale->items->first()->product->name }} × {{ $sale->items->first()->quantity }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $sale->invoice_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $sale->created_at->diffForHumans() }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                    UGX {{ number_format($sale->total_amount) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">No recent sales</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recently Added Products Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Recently Added Products</h3>
                    <a href="{{ route('products.index') }}" class="text-sm text-matrix-green hover:underline">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <tbody class="divide-y divide-gray-200">
                        @forelse($recentProducts as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $product->batch_number }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">FIFO priority</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                    +{{ $product->quantity }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-500">No products added recently</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Alerts Row (Low Stock & Expiring Products) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @if($lowStockCount > 0)
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <h4 class="font-semibold text-yellow-800">Low Stock Alert</h4>
                                <a href="{{ route('reports.low-stock') }}" class="text-xs text-yellow-700 hover:underline">View all</a>
                            </div>
                            <p class="text-sm text-yellow-700 mt-1">{{ $lowStockCount }} product(s) running low:</p>
                            <div class="mt-3 space-y-1">
                                @foreach($lowStockProducts as $product)
                                    <div class="flex justify-between text-sm">
                                        <span class="text-yellow-800">{{ $product->name }}</span>
                                        <span class="font-medium text-yellow-800">{{ $product->quantity }} units left</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($expiringCount > 0)
                <div class="bg-orange-50 border border-orange-200 rounded-xl p-5">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <h4 class="font-semibold text-orange-800">Expiring Products Soon</h4>
                                <a href="{{ route('reports.expiring') }}" class="text-xs text-orange-700 hover:underline">View all</a>
                            </div>
                            <p class="text-sm text-orange-700 mt-1">{{ $expiringCount }} product(s) expire within 5 months:</p>
                            <div class="mt-3 space-y-1">
                                @foreach($expiringProducts as $product)
                                    <div class="flex justify-between text-sm">
                                        <span class="text-orange-800">{{ $product->name }}</span>
                                        <span class="font-medium text-orange-800">{{ $product->expiry_date->format('Y-m-d') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesTrendChart')?.getContext('2d');
            if (ctx) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($salesData['labels']) !!},
                        datasets: [{
                            label: 'Revenue (UGX)',
                            data: {!! json_encode($salesData['values']) !!},
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointBackgroundColor: '#10B981'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: (ctx) => `UGX ${ctx.raw.toLocaleString()}` } }
                        },
                        scales: {
                            y: {
                                ticks: {
                                    callback: (val) => `UGX ${(val/1000).toFixed(0)}k`,
                                    maxTicksLimit: 6
                                },
                                grid: { color: '#E5E7EB' }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }
        });
    </script>
@endpush
