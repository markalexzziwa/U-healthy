<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'supplier_id', 'quantity', 'cost_price',
        'purchase_date', 'invoice_number', 'batch_number', 'expiry_date'
    ];

    protected $casts = ['purchase_date' => 'date', 'expiry_date' => 'date', 'cost_price' => 'decimal:2'];

    protected static function booted()
    {
        static::created(function ($purchase) {
            $product = Product::find($purchase->product_id);
            $product->quantity += $purchase->quantity;
            $product->save();

            StockBatch::create([
                'product_id' => $purchase->product_id,
                'batch_number' => $purchase->batch_number,
                'quantity' => $purchase->quantity,
                'expiry_date' => $purchase->expiry_date,
                'cost_price' => $purchase->cost_price,
                'purchase_date' => $purchase->purchase_date,
                'purchase_id' => $purchase->id,
            ]);
        });
    }

    public function product() { return $this->belongsTo(Product::class); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
}
