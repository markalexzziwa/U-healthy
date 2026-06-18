<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'batch_number', 'quantity', 'expiry_date',
        'cost_price', 'purchase_date', 'purchase_id'
    ];

    protected $casts = ['expiry_date' => 'date', 'purchase_date' => 'date', 'cost_price' => 'decimal:2'];

    public function product() { return $this->belongsTo(Product::class); }
    public function purchase() { return $this->belongsTo(Purchase::class); }
}
