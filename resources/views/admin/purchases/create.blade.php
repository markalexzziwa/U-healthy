@extends('layouts.app')
@section('title', 'Record Purchase')
@section('content')
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <h1 class="text-2xl font-bold mb-6">Record New Purchase</h1>
        <form method="POST" action="{{ route('purchases.store') }}" class="bg-white rounded-xl shadow-sm p-6 space-y-4">
            @csrf
            <div><label>Product</label><select name="product_id" required class="w-full mt-1 px-3 py-2 border rounded-lg">@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
            <div><label>Supplier</label><select name="supplier_id" required class="w-full mt-1 px-3 py-2 border rounded-lg">@foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
            <div><label>Quantity</label><input type="number" name="quantity" required min="1" class="w-full mt-1 px-3 py-2 border rounded-lg"></div>
            <div><label>Cost Price (per unit)</label><input type="number" step="0.01" name="cost_price" required class="w-full mt-1 px-3 py-2 border rounded-lg"></div>
            <div><label>Purchase Date</label><input type="date" name="purchase_date" value="{{ date('Y-m-d') }}" required class="w-full mt-1 px-3 py-2 border rounded-lg"></div>
            <div><label>Invoice Number</label><input type="text" name="invoice_number" required class="w-full mt-1 px-3 py-2 border rounded-lg"></div>
            <div><label>Batch Number</label><input type="text" name="batch_number" required class="w-full mt-1 px-3 py-2 border rounded-lg"></div>
            <div><label>Expiry Date</label><input type="date" name="expiry_date" required class="w-full mt-1 px-3 py-2 border rounded-lg"></div>
            <button type="submit" class="bg-matrix-green text-white px-4 py-2 rounded-lg w-full">Save Purchase</button>
        </form>
    </div>
@endsection
