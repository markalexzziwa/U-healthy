@extends('layouts.app')
@section('title', 'Sale Details')
@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-xl shadow-sm p-6 max-w-3xl mx-auto">
            <div class="flex justify-between items-center border-b pb-4 mb-4">
                <h1 class="text-2xl font-bold">Invoice #{{ $sale->invoice_number }}</h1>
                <a href="{{ route('sales.invoice', $sale) }}" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Print Invoice</a>
            </div>
            <dl class="grid grid-cols-2 gap-4 mb-6">
                <dt class="font-semibold">Date & Time:</dt><dd>{{ $sale->sale_date->format('d/m/Y H:i') }}</dd>
                <dt class="font-semibold">Customer:</dt><dd>{{ $sale->customer_name ?? 'Walk‑in' }}</dd>
                <dt class="font-semibold">Cashier:</dt><dd>{{ $sale->user->name }}</dd>
            </dl>
            <h3 class="font-semibold text-lg mb-2">Items Sold</h3>
            <table class="w-full border-t">
                <thead class="bg-gray-50"><tr><th class="p-2 text-left">Product</th><th class="p-2 text-right">Qty</th><th class="p-2 text-right">Price</th><th class="p-2 text-right">Subtotal</th></tr></thead>
                <tbody>
                @foreach($sale->items as $item)
                    <tr><td class="p-2">{{ $item->product->name }}</td><td class="p-2 text-right">{{ $item->quantity }}</td><td class="p-2 text-right">{{ number_format($item->price) }}</td><td class="p-2 text-right">{{ number_format($item->subtotal) }}</td></tr>
                @endforeach
                </tbody>
                <tfoot><tr class="border-t font-bold"><td colspan="3" class="p-2 text-right">Total:</td><td class="p-2 text-right">{{ number_format($sale->total_amount) }}</td></tr></tfoot>
            </table>
        </div>
    </div>
@endsection
