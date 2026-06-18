@extends('layouts.app')

@section('title', 'Purchase Details - THE MATRIX')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto">
            <!-- Card -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <!-- Gradient Header -->
                <div class="bg-gradient-to-r from-matrix-green to-matrix-blue px-6 py-4 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Purchase Details</h1>
                        <p class="text-white/80 text-sm">Invoice #{{ $purchase->invoice_number }}</p>
                    </div>
                    <a href="{{ route('purchases.index') }}" class="text-white/80 hover:text-white transition text-sm flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Back to purchases
                    </a>
                </div>

                <!-- Details Body -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Left column -->
                        <div class="space-y-4">
                            <div class="border-b border-gray-100 pb-2">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Date</dt>
                                <dd class="text-gray-800 font-medium">{{ $purchase->purchase_date->format('d M Y') }}</dd>
                            </div>
                            <div class="border-b border-gray-100 pb-2">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Product</dt>
                                <dd class="text-gray-800 font-medium">{{ $purchase->product->name }}</dd>
                                <dd class="text-xs text-gray-500">Batch: {{ $purchase->batch_number }}</dd>
                            </div>
                            <div class="border-b border-gray-100 pb-2">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Supplier</dt>
                                <dd class="text-gray-800 font-medium">{{ $purchase->supplier->name }}</dd>
                            </div>
                        </div>

                        <!-- Right column -->
                        <div class="space-y-4">
                            <div class="border-b border-gray-100 pb-2">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Quantity</dt>
                                <dd class="text-gray-800 font-medium">{{ number_format($purchase->quantity) }} units</dd>
                            </div>
                            <div class="border-b border-gray-100 pb-2">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Cost per unit</dt>
                                <dd class="text-gray-800 font-medium">UGX {{ number_format($purchase->cost_price) }}</dd>
                            </div>
                            <div class="border-b border-gray-100 pb-2">
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total cost</dt>
                                <dd class="text-gray-800 font-bold text-lg text-matrix-green">UGX {{ number_format($purchase->cost_price * $purchase->quantity) }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Expiry date</dt>
                                @php
                                    $expiry = \Carbon\Carbon::parse($purchase->expiry_date);
                                    $isExpired = $expiry->isPast();
                                @endphp
                                <dd class="text-gray-800 font-medium {{ $isExpired ? 'text-red-500' : '' }}">
                                    {{ $expiry->format('d M Y') }}
                                    @if($isExpired) <span class="text-red-500 text-xs">(Expired)</span> @endif
                                </dd>
                            </div>
                        </div>
                    </div>

                    <!-- Optional: summary badge -->
                    <div class="mt-6 pt-4 border-t border-gray-100 flex justify-end">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Stock updated
                    </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
