<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('user', 'items.product')->latest()->paginate(20);
        return view('admin.sales.index', compact('sales'));
    }

    public function pos()
    {
        $products = Product::with('category')->where('quantity', '>', 0)->orderBy('name')->get();
        return view('admin.sales.pos', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|json',  // Expect JSON string from the frontend
            'customer_name' => 'nullable|string|max:255',
        ]);

        $items = json_decode($request->items, true);
        if (!$items || count($items) == 0) {
            return back()->with('error', 'Cart is empty.');
        }

        DB::beginTransaction();
        try {
            // Validate stock and calculate total
            $total = 0;
            foreach ($items as $item) {
                $product = Product::findOrFail($item['id']);
                if ($product->quantity < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}. Only {$product->quantity} left.");
                }
                $total += $product->price * $item['quantity'];
            }

            // Create sale record
            $sale = Sale::create([
                'user_id' => auth()->id(),
                'customer_name' => $request->customer_name,
                'sale_date' => now(),
                'total_amount' => $total,
            ]);

            // Process each item: create SaleItem, decrease product stock, and apply FIFO to batches
            foreach ($items as $item) {
                $product = Product::findOrFail($item['id']);
                $subtotal = $product->price * $item['quantity'];

                // Create sale item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                // ** Decrease product stock **
                $product->quantity -= $item['quantity'];
                $product->save();

                // ** Apply FIFO to stock batches **
                $this->updateStockBatches($item['id'], $item['quantity']);
            }

            DB::commit();
            return redirect()->route('sales.show', $sale)
                ->with('success', 'Sale completed. Invoice: ' . $sale->invoice_number);
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Deduct quantity from stock batches using FIFO (oldest expiry first)
     */
    private function updateStockBatches($productId, $quantityToDeduct)
    {
        $batches = StockBatch::where('product_id', $productId)
            ->where('quantity', '>', 0)
            ->orderBy('expiry_date', 'asc')
            ->get();

        $remaining = $quantityToDeduct;
        foreach ($batches as $batch) {
            if ($remaining <= 0) break;
            $deduct = min($batch->quantity, $remaining);
            $batch->quantity -= $deduct;
            $batch->save();
            $remaining -= $deduct;
        }
    }

    public function show(Sale $sale)
    {
        $sale->load('user', 'items.product');
        return view('admin.sales.show', compact('sale'));
    }

    public function invoice(Sale $sale)
    {
        $sale->load('user', 'items.product');
        return view('admin.sales.invoice', compact('sale'));
    }
}
