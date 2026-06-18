@extends('layouts.app')
@section('title', 'Sales History')
@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Sales Transactions</h1>
        <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                <tr><th>Invoice</th><th>Date</th><th>Customer</th><th>Total (UGX)</th><th>Cashier</th><th>Actions</th></tr>
                </thead>
                <tbody>
                @foreach($sales as $sale)
                    <tr>
                        <td class="px-6 py-4">{{ $sale->invoice_number }}</td>
                        <td class="px-6 py-4">{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">{{ $sale->customer_name ?? 'Walk-in' }}</td>
                        <td class="px-6 py-4">{{ number_format($sale->total_amount) }}</td>
                        <td class="px-6 py-4">{{ $sale->user->name }}</td>
                        <td class="px-6 py-4"><a href="{{ route('sales.show', $sale) }}" class="text-blue-600">View</a> | <a href="{{ route('sales.invoice', $sale) }}" target="_blank" class="text-green-600">Invoice</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            {{ $sales->links() }}
        </div>
    </div>
@endsection
