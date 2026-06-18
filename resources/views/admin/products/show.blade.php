@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-matrix-green to-matrix-blue px-6 py-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-white">{{ $product->name }}</h1>
                <div class="flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="bg-white text-matrix-green px-4 py-1 rounded-lg text-sm font-semibold">Edit</a>
                    <a href="{{ route('products.index') }}" class="bg-white/20 text-white px-4 py-1 rounded-lg text-sm">Back</a>
                </div>
            </div>

            <div class="p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="border-b pb-2"><dt class="text-gray-500 text-sm">Generic Name</dt><dd class="font-medium">{{ $product->generic_name }}</dd></div>
                    <div class="border-b pb-2"><dt class="text-gray-500 text-sm">Category</dt><dd class="font-medium">{{ $product->category->name }}</dd></div>
                    <div class="border-b pb-2"><dt class="text-gray-500 text-sm">Manufacturer</dt><dd class="font-medium">{{ $product->manufacturer }}</dd></div>
                    <div class="border-b pb-2"><dt class="text-gray-500 text-sm">Batch Number</dt><dd class="font-medium">{{ $product->batch_number }}</dd></div>
                    <div class="border-b pb-2"><dt class="text-gray-500 text-sm">Expiry Date</dt><dd class="font-medium {{ $product->expiry_date->isPast() ? 'text-red-600' : '' }}">{{ $product->expiry_date->format('d M Y') }}</dd></div>
                    <div class="border-b pb-2"><dt class="text-gray-500 text-sm">Price (UGX)</dt><dd class="font-medium">{{ number_format($product->price) }}</dd></div>
                    <div class="border-b pb-2"><dt class="text-gray-500 text-sm">Current Stock</dt><dd class="font-medium {{ $product->quantity <= 10 ? 'text-red-600' : ($product->quantity <= 50 ? 'text-yellow-600' : 'text-green-600') }}">{{ $product->quantity }} units</dd></div>
                    <div class="border-b pb-2"><dt class="text-gray-500 text-sm">SKU</dt><dd class="font-medium">{{ $product->sku }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
@endsection
