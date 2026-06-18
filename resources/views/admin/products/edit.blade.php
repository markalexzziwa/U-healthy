@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-matrix-green to-matrix-blue px-6 py-4">
                <h1 class="text-2xl font-bold text-white">Edit Product: {{ $product->name }}</h1>
            </div>

            <form method="POST" action="{{ route('products.update', $product) }}" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                    <select name="category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-matrix-green">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ ($product->category_id == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Same fields as create, pre‑filled with $product values -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label>Product Name *</label><input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-2 border rounded-lg"></div>
                    <div><label>Generic Name *</label><input type="text" name="generic_name" value="{{ old('generic_name', $product->generic_name) }}" required class="w-full px-4 py-2 border rounded-lg"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label>Manufacturer *</label><input type="text" name="manufacturer" value="{{ old('manufacturer', $product->manufacturer) }}" required class="w-full px-4 py-2 border rounded-lg"></div>
                    <div><label>Batch Number *</label><input type="text" name="batch_number" value="{{ old('batch_number', $product->batch_number) }}" required class="w-full px-4 py-2 border rounded-lg"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label>Expiry Date *</label><input type="date" name="expiry_date" value="{{ old('expiry_date', $product->expiry_date->format('Y-m-d')) }}" required class="w-full px-4 py-2 border rounded-lg"></div>
                    <div><label>Price (UGX) *</label><input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full px-4 py-2 border rounded-lg"></div>
                </div>
                <div>
                    <label>Current Quantity *</label>
                    <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" required class="w-full px-4 py-2 border rounded-lg">
                    <p class="text-xs text-gray-500 mt-1">Changing quantity here directly is allowed, but consider recording purchases instead.</p>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('products.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-matrix-green text-white rounded-lg hover:bg-matrix-green-dark">Update Product</button>
                </div>
            </form>
        </div>
    </div>
@endsection
