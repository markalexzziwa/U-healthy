@extends('layouts.app')

@section('title', 'Reports & Analytics - THE MATRIX')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Reports & Analytics</h1>
            <p class="text-gray-600">Insights to keep your pharmacy growing</p>
        </div>

        <!-- Date Range Filter -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <form method="GET" action="{{ route('reports.sales') }}" class="flex flex-wrap gap-4 items-end" id="report-filter-form">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                    <select name="range" id="range-select" class="px-4 py-2 border rounded-lg">
                        <option value="7" {{ request('range') == '7' ? 'selected' : '' }}>Last 7 days</option>
                        <option value="30" {{ request('range') == '30' ? 'selected' : '' }}>Last 30 days</option>
                        <option value="90" {{ request('range') == '90' ? 'selected' : '' }}>Last 90 days</option>
                        <option value="custom" {{ request('range') == 'custom' ? 'selected' : '' }}>Custom Range</option>
                    </select>
                </div>
                <div id="custom-dates" class="flex gap-4 {{ request('range') == 'custom' ? '' : 'hidden' }}">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">From</label>
                        <input type="date" name="start_date" value="{{ request('start_date', $startDate->format('Y-m-d')) }}" class="px-4 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">To</label>
                        <input type="date" name="end_date" value="{{ request('end_date', $endDate->format('Y-m-d')) }}" class="px-4 py-2 border rounded-lg">
                    </div>
                </div>
                <button type="submit" class="bg-matrix-green text-white px-5 py-2 rounded-lg hover:bg-matrix-green-dark transition">Apply</button>
                <a href="{{ route('reports.sales') }}" class="text-gray-600 hover:text-gray-800 px-3 py-2">Reset</a>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-matrix-green card-hover">
                <div class="flex justify-between">
                    <div><p class="text-gray-500 text-sm">Total Revenue</p><p class="text-2xl font-bold text-gray-800">UGX {{ number_format($totalRevenue) }}</p></div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-matrix-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-matrix-blue card-hover">
                <div class="flex justify-between">
                    <div><p class="text-gray-500 text-sm">Net Profit</p><p class="text-2xl font-bold text-gray-800">UGX {{ number_format($netProfit) }}</p></div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-matrix-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500 card-hover">
                <div class="flex justify-between">
                    <div><p class="text-gray-500 text-sm">Total Sales</p><p class="text-2xl font-bold text-gray-800">{{ $totalTransactions }}</p></div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500 card-hover">
                <div class="flex justify-between">
                    <div><p class="text-gray-500 text-sm">Avg. Order Value</p><p class="text-2xl font-bold text-gray-800">UGX {{ number_format($averageOrderValue) }}</p></div>
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales Trend Chart -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Sales Trend</h3>
                <div class="flex gap-2">
                    <button id="chart-week" class="chart-toggle px-3 py-1 text-sm rounded-lg bg-matrix-green text-white">Week</button>
                    <button id="chart-month" class="chart-toggle px-3 py-1 text-sm rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">Month</button>
                </div>
            </div>
            <div class="relative h-80">
                <canvas id="sales-chart"></canvas>
            </div>
        </div>

        <!-- Top Products Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-8">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Top Selling Products</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Quantity Sold</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Revenue (UGX)</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($topProducts as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $product['name'] }}</div>
                                <div class="text-xs text-gray-500">{{ $product['generic_name'] ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4 text-right">{{ number_format($product['total_quantity']) }}</td>
                            <td class="px-6 py-4 text-right">UGX {{ number_format($product['total_revenue']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-500">No sales data for this period</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Alerts Section (Low Stock & Expiring Products) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @if($lowStockCount > 0)
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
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
                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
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

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rangeSelect = document.getElementById('range-select');
            const customDates = document.getElementById('custom-dates');
            rangeSelect.addEventListener('change', function() {
                customDates.classList.toggle('hidden', this.value !== 'custom');
            });

            let currentData = {
                week: {!! json_encode($weeklySales) !!},
                month: {!! json_encode($monthlySales) !!}
            };
            let currentView = 'week';
            const ctx = document.getElementById('sales-chart').getContext('2d');
            let chart = new Chart(ctx, {
                type: 'line',
                data: currentData.week,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: { callbacks: { label: ctx => `UGX ${ctx.raw.toLocaleString()}` } }
                    },
                    scales: {
                        y: {
                            ticks: { maxTicksLimit: 6, callback: val => `UGX ${val.toLocaleString()}` }
                        }
                    }
                }
            });

            function switchView(view) {
                currentView = view;
                chart.data = currentData[view];
                chart.update();
                document.querySelectorAll('.chart-toggle').forEach(btn => {
                    if ((view === 'week' && btn.id === 'chart-week') || (view === 'month' && btn.id === 'chart-month')) {
                        btn.classList.add('bg-matrix-green', 'text-white');
                        btn.classList.remove('bg-gray-200', 'text-gray-700');
                    } else {
                        btn.classList.remove('bg-matrix-green', 'text-white');
                        btn.classList.add('bg-gray-200', 'text-gray-700');
                    }
                });
            }

            document.getElementById('chart-week').addEventListener('click', () => switchView('week'));
            document.getElementById('chart-month').addEventListener('click', () => switchView('month'));
        });
    </script>
@endpush
