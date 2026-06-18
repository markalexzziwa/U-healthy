<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = ['sale_id', 'product_id', 'quantity', 'price', 'subtotal'];

    protected $casts = ['price' => 'decimal:2', 'subtotal' => 'decimal:2'];

    protected static function booted()
    {
        static::created(function ($saleItem) {
            $product = Product::find($saleItem->product_id);
            $product->quantity -= $saleItem->quantity;
            $product->save();

            // FIFO on stock batches
            $remaining = $saleItem->quantity;
            $batches = StockBatch::where('product_id', $saleItem->product_id)
                ->where('quantity', '>', 0)
                ->orderBy('expiry_date', 'asc')
                ->get();

            foreach ($batches as $batch) {
                if ($remaining <= 0) break;
                $deduct = min($batch->quantity, $remaining);
                $batch->quantity -= $deduct;
                $batch->save();
                $remaining -= $deduct;
            }
        });
    }

    public function sale() { return $this->belongsTo(Sale::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
