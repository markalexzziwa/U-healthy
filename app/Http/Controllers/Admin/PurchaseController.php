<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Purchase;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('product', 'supplier')->latest()->paginate(20);
        return view('admin.purchases.index', compact('purchases'));
    }

    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all();
        return view('admin.purchases.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'cost_price' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'invoice_number' => 'required|string|unique:purchases',
            'batch_number' => 'required|string',
            'expiry_date' => 'required|date|after:today',
        ]);
        Purchase::create($request->all());
        return redirect()->route('purchases.index')->with('success', 'Purchase recorded. Stock updated.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('product', 'supplier');
        return view('admin.purchases.show', compact('purchase'));
    }
}
